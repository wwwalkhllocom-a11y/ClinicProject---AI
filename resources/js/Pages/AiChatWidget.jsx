import { useState, useRef } from "react";
import { ChatBubbleLeftRightIcon, XMarkIcon } from '@heroicons/react/24/outline';

export default function AiChatWidget({ onSend }) {
  const [open, setOpen] = useState(false);
  const [input, setInput] = useState("");
  const [messages, setMessages] = useState([]);
  const inputRef = useRef();

  const handleSend = async () => {
    if (!input.trim()) return;
    setMessages([...messages, { role: "user", content: input }]);
    setInput("");
    if (onSend) {
      const aiReply = await onSend(input);
      setMessages(msgs => [...msgs, { role: "ai", content: aiReply }]);
    }
    inputRef.current?.focus();
  };

  return (
    <>
      {/* Floating button */}
      <button
        className="fixed bottom-6 right-6 z-50 bg-indigo-600 text-white rounded-full shadow-lg p-4 hover:bg-indigo-700 transition"
        onClick={() => setOpen(true)}
        aria-label="Chat with AI"
        style={{ boxShadow: "0 4px 24px rgba(99,102,241,0.2)" }}
      >
        <ChatBubbleLeftRightIcon className="w-7 h-7" />
      </button>

      {/* Popup chat box */}
      {open && (
        <div className="fixed bottom-24 right-6 z-50 w-80 bg-white dark:bg-gray-900 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 flex flex-col">
          <div className="flex items-center justify-between px-4 py-3 border-b border-gray-100 dark:border-gray-800">
            <span className="font-bold text-indigo-600 dark:text-indigo-400">AI Assistant</span>
            <button onClick={() => setOpen(false)} className="text-gray-400 hover:text-rose-500">
              <XMarkIcon className="w-6 h-6" />
            </button>
          </div>
          <div className="flex-1 overflow-y-auto px-4 py-2 space-y-2" style={{ maxHeight: 260 }}>
            {messages.length === 0 && (
              <div className="text-gray-400 text-sm text-center mt-8">Ask me anything about your clinic data!</div>
            )}
            {messages.map((msg, idx) => (
              <div key={idx} className={`flex ${msg.role === "user" ? "justify-end" : "justify-start"}`}>
                <div className={`px-3 py-2 rounded-lg text-sm ${msg.role === "user" ? "bg-indigo-600 text-white" : "bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100"}`}>
                  {msg.content}
                </div>
              </div>
            ))}
          </div>
          <div className="flex items-center gap-2 px-4 py-3 border-t border-gray-100 dark:border-gray-800">
            <input
              ref={inputRef}
              type="text"
              className="flex-1 rounded-lg border border-gray-200 dark:border-gray-700 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 dark:bg-gray-900 dark:text-gray-100"
              placeholder="Type your question…"
              value={input}
              onChange={e => setInput(e.target.value)}
              onKeyDown={e => e.key === "Enter" && handleSend()}
            />
            <button
              onClick={handleSend}
              className="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-semibold text-sm transition"
            >
              Send
            </button>
          </div>
        </div>
      )}
    </>
  );
}