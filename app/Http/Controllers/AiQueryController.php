<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AiQueryController extends Controller
{
    public function query(Request $request)
    {
        $request->validate(['question' => 'required|string|max:500']);
        $question = $request->input('question');

        try {
            // 1. Get database schema to provide context to the AI
            $schema = $this->getDatabaseSchema();

            // 2. Build the prompt for the AI
            $prompt = $this->buildPrompt($question, $schema);

            // 3. Call the OpenRouter API
            $openRouterApiKey = env('OPENROUTER_API_KEY'); // get API key from .env file 

            if (empty($openRouterApiKey)) {
                Log::error('Missing OpenRouter API key');
                return response()->json(['error' => 'OpenRouter API key not configured.'], 500);
            }

            try {
                $response = Http::timeout(60)
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . $openRouterApiKey,
                        'Content-Type' => 'application/json',
                    ])
                    ->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => ('deepseek/deepseek-r1-0528:free'), 
                        'messages' => [
                            ['role' => 'system', 'content' => 'You are an expert Laravel database assistant. Your task is to convert a natural language question into a raw SQL query. Only generate SELECT queries. Your final output must be ONLY a JSON object with a single key "query". Do not include any explanations, comments, or additional text. Only output the raw JSON.'],
                            ['role' => 'user', 'content' => $prompt]
                        ],
                        'temperature' => 0.1,
                    ]);

            } catch (\Throwable $ex) {
                Log::error('AI API request exception', ['message' => $ex->getMessage()]);
                return response()->json(['error' => 'Failed to communicate with the AI model (request exception).'], 500);
            }

            // Log status and body to help debug failures
            Log::info('AI API response details', ['status' => $response->status(), 'body' => $response->body()]);

            if ($response->failed()) {
                $body = $response->body();
                Log::error('AI API call failed', ['status' => $response->status(), 'response' => $body]);

                // When APP_DEBUG is true, include the API response to help debugging locally
                // If the model isn't available on OpenRouter, surface a clearer message
                if ($response->status() === 404) {
                    Log::error('Model endpoint not found on OpenRouter', ['response' => $body]);
                    return response()->json(['error' => 'Selected model not available on OpenRouter. Check OPENROUTER_MODEL in .env or pick a different model.','status' => $response->status(), 'body' => $body], 400);
                }

                if (config('app.debug')) {
                    return response()->json(['error' => 'Failed to communicate with the AI model.', 'status' => $response->status(), 'body' => $body], 500);
                }

                return response()->json(['error' => 'Failed to communicate with the AI model.'], 500);
            }

            // 4. Extract and clean the content
            $content = $response->json()['choices'][0]['message']['content'] ?? '';
            Log::info('Raw AI Response', ['content' => $content]);
            
            // Extract JSON from the response (handles Markdown code blocks and extra text)
            $jsonMatch = [];
            if (preg_match('/\{[^}]*\}/', $content, $jsonMatch)) {
                $content = $jsonMatch[0];
            } else {
                // If regex fails, try to clean up the content
                $content = preg_replace('/```json\s*/', '', $content);
                $content = preg_replace('/\s*```.*$/s', '', $content); // Remove everything after the code block
                $content = trim($content);
            }

            Log::info('Cleaned AI Response', ['content' => $content]);

            // 5. Parse the JSON and extract the query
            $contentArray = json_decode($content, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('AI Response JSON parse error', [
                    'content' => $content,
                    'error' => json_last_error_msg()
                ]);
                return response()->json(['error' => 'Failed to parse AI response.'], 500);
            }

            $sqlQuery = $contentArray['query'] ?? '';

            if (empty($sqlQuery)) {
                Log::error('Empty SQL query in AI response', ['contentArray' => $contentArray]);
                return response()->json(['error' => 'AI did not generate a valid query.'], 500);
            }

            if (!$this->isSafeQuery($sqlQuery)) {
                Log::error('Unsafe query detected', ['query' => $sqlQuery]);
                return response()->json(['error' => 'The generated query is not allowed. Only SELECT queries are permitted.'], 400);
            }

            // 6. Execute the query
            $results = DB::select($sqlQuery);

            return response()->json(['results' => $results]);

        } catch (\Exception $e) {
            Log::error('AI Query Exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'An error occurred while processing your request.'], 500);
        }
    }

    /**
     * Get a simplified string representation of the database schema.
     */
    private function getDatabaseSchema(): string
    {
        $schema = "";
        $tables = ['patients', 'appointments', 'treatment_records', 'payments']; // Manually list relevant tables from your project

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $columns = Schema::getColumnListing($table);
                $schema .= "Table `{$table}` has columns: " . implode(', ', $columns) . ".\n";
            }
        }
        return $schema;
    }

    /**
     * Build the full prompt to send to the AI.
     */
    private function buildPrompt(string $question, string $schema): string
    {
        return <<<PROMPT
        Here is the database schema:
        {$schema}

        The user's question is: "{$question}"

        RULES:
        1. Only generate a raw SQL query.
        2. The query must be a SELECT statement.
        3. Do NOT generate any INSERT, UPDATE, DELETE, or DROP statements.
        4. Your output must be a single, valid JSON object with one key: "query".
        Example: {"query": "SELECT name FROM patients WHERE age > 30;"}
        PROMPT;
    }

    /**
     * 🚨 Basic security check to ensure only SELECT queries are run.
     */
    private function isSafeQuery(string $query): bool
    {
        if (empty($query)) {
            return false;
        }
        // Trim whitespace and check if the query starts with "SELECT" (case-insensitive).
        $trimmedQuery = ltrim($query);
        return Str::startsWith(strtoupper($trimmedQuery), 'SELECT');
    }
}