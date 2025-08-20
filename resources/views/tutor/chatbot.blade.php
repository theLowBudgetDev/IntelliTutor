@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h2 class="text-2xl font-semibold mb-4">Intelligent Tutor</h2>
        <p class="mb-4">Ask any question, and I’ll help you learn with IntelliTutor!</p>

        <div id="chatContainer" class="mb-4"></div>

        <form id="tutorForm" class="flex flex-col sm:flex-row gap-4">
            @csrf
            <input type="text" id="question" placeholder="e.g., What is a function in JavaScript?" class="flex-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 flex items-center">
                <span>Ask</span>
                <svg id="loadingSpinner" class="animate-spin h-5 w-5 ml-2 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
    </div>
</div>

<script src="{{ asset('js/marked.min.js') }}" onload="console.log('Marked.js loaded successfully')" onerror="console.error('Failed to load Marked.js')"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof marked === 'undefined') {
            console.error('Marked.js failed to load. Falling back to plain text.');
        } else {
            console.log('Marked.js is available');
        }

        const API_KEY = "{{ env('OPENROUTER_API_KEY') }}";
        const MODEL = "meta-llama/llama-3.3-70b-instruct:free";
        const form = document.getElementById('tutorForm');
        const chatContainer = document.getElementById('chatContainer');
        const questionInput = document.getElementById('question');
        const loadingSpinner = document.getElementById('loadingSpinner');
        let lastRequestTime = 0;
        let messages = [{ role: "system", content: "You are an educational tutor called IntelliTutor for a Student Intelligent Tutoring System (SITS). Provide detailed, comprehensive answers to questions, including examples and explanations of concepts, and scope. Do not include reasoning steps unless explicitly asked; focus on delivering the answer directly." }];

        if (!API_KEY || API_KEY === "") {
            console.error('API Key is not set. Check your .env file for OPENROUTER_API_KEY.');
            addMessageToUI('ai', 'Error: API Key is missing. Please configure the API key.');
            return;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const userQuestion = questionInput.value.trim();
            if (!userQuestion) return;

            const now = Date.now();
            const delay = Math.max(3000 - (now - lastRequestTime), 0);
            if (delay > 0) {
                await new Promise(resolve => setTimeout(resolve, delay));
            }

            addMessageToUI('user', userQuestion);
            messages.push({ role: "user", content: userQuestion });
            questionInput.value = '';
            lastRequestTime = Date.now();

            loadingSpinner.classList.remove('hidden');

            let attempt = 0;
            const maxAttempts = 3;
            const baseDelay = 1000;

            while (attempt < maxAttempts) {
                try {
                    const headers = {
                        "Authorization": `Bearer ${API_KEY}`,
                        "Content-Type": "application/json"
                    };
                    console.log('Request Headers:', headers);

                    const response = await fetch("https://openrouter.ai/api/v1/chat/completions", {
                        method: "POST",
                        headers: headers,
                        body: JSON.stringify({
                            model: MODEL,
                            messages: messages,
                            max_tokens: 1000,
                            temperature: 0.7,
                            top_p: 0.9
                        })
                    });

                    const data = await response.json();
                    console.log('API Response Status:', response.status);
                    console.log('API Response Data:', data);
                    loadingSpinner.classList.add('hidden');

                    if (response.ok && data.choices && data.choices[0].message.content) {
                        const aiResponse = data.choices[0].message.content.trim();
                        if (aiResponse) {
                            addMessageToUI('ai', aiResponse);
                            messages.push({ role: "assistant", content: aiResponse });
                        } else {
                            addMessageToUI('ai', 'Error: Empty response from the tutor.');
                        }
                        break;
                    } else if (response.status === 429) {
                        attempt++;
                        const waitTime = baseDelay * Math.pow(2, attempt);
                        console.log(`Rate limit hit. Retrying after ${waitTime}ms...`);
                        await new Promise(resolve => setTimeout(resolve, waitTime));
                    } else if (data.error) {
                        addMessageToUI('ai', `Error: ${data.error.message || 'Unable to get a response'}`);
                        break;
                    } else {
                        addMessageToUI('ai', 'Error: No valid response received. Check console for details.');
                        break;
                    }
                } catch (error) {
                    loadingSpinner.classList.add('hidden');
                    console.error('Fetch Error Details:', error.name, error.message);
                    addMessageToUI('ai', `Error: ${error.message}`);
                    break;
                }
            }

            if (attempt >= maxAttempts) {
                addMessageToUI('ai', 'Error: Max retry attempts reached. Please try again later.');
            }
        });

        function addMessageToUI(sender, content) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `mb-4 p-4 rounded ${sender === 'user' ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200' : 'bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200'}`;
            const parsedContent = typeof marked !== 'undefined' ? marked.parse(content) : content;
            messageDiv.innerHTML = `<strong>${sender === 'user' ? 'You' : 'IntelliTutor'}:</strong> ${parsedContent}`;
            chatContainer.appendChild(messageDiv);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    });
</script>
@endsection