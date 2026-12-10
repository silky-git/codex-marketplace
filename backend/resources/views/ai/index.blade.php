<x-layouts.admin>
    @php
        $metaTitle = __('general.ai_assistant');
    @endphp
    <x-slot name="title"></x-slot>

    <x-slot name="content">
        {{-- CDN: ECharts (deferred) --}}
        <script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js" defer></script>

        {{-- Chat Container --}}
        <div
            class="w-full h-screen bg-white flex flex-col sm:h-[95vh] sm:max-w-4xl sm:rounded-2xl sm:shadow-lg font-sans">
            <!-- Header -->
            <header class="flex items-center justify-between p-4 sm:p-5 border-b border-gray-200">
                <div class="flex items-center space-x-4 rtl:space-x-reverse">
                    <div class="relative">
                        <img alt="Silky Systems AI" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full"
                            src="data:image/png;base64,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"
                            alt="AI Avatar">
                        <span
                            class="absolute bottom-0 right-0 rtl:left-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800">{{ __('general.ai_assistant') }}</h2>
                        <p id="status-text" class="text-sm text-green-500">
                            {{ __('general.Online - Company ID:') }} {{ company_id() }}
                        </p>
                    </div>
                </div>
            </header>

            <!-- Chat Messages -->
            <main id="chat-container" class="flex-1 p-4 sm:p-8 overflow-y-auto custom-scrollbar"></main>

            <!-- Input -->
            <footer class="p-4 sm:p-6 bg-white border-t border-gray-200">
                <div
                    class="flex items-center bg-gray-100 rounded-full transition-all duration-300 focus-within:ring-2 focus-within:ring-blue-500">
                    <input id="user-input" type="text" placeholder="{{ __('general.ask_question') }}"
                        class="flex-1 bg-transparent px-5 py-3 border-none outline-none focus:outline-none focus:ring-0 text-gray-700" />

                    <button id="send-button"
                        class="bg-blue-500 text-white rounded-full w-10 h-10 flex-shrink-0 flex items-center justify-center hover:bg-blue-600 transition-all m-1.5 disabled:bg-blue-400 disabled:cursor-not-allowed">
                        {{-- The icon inside this button will be managed by JavaScript --}}
                    </button>
                </div>
            </footer>
        </div>

        <!-- Styles -->
        <style>
            .custom-scrollbar::-webkit-scrollbar {
                width: 8px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background-color: #d1d5db;
                border-radius: 20px;
                border: 3px solid #fff;
            }

            .chat-message {
                animation: fadeIn 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .typing-indicator span {
                animation: pulse 1.4s infinite ease-in-out;
            }

            .typing-indicator span:nth-child(1) {
                animation-delay: -0.32s;
            }

            .typing-indicator span:nth-child(2) {
                animation-delay: -0.16s;
            }

            .typing-indicator span:nth-child(3) {
                animation-delay: 0s;
            }

            @keyframes pulse {

                0%,
                80%,
                100% {
                    transform: scale(0);
                }

                40% {
                    transform: scale(1);
                }
            }
        </style>

        <!-- Scripts -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const chatContainer = document.getElementById('chat-container');
                const userInput = document.getElementById('user-input');
                const sendButton = document.getElementById('send-button');

                const companyId = '{{ company_id() }}';
                const AI_AVATAR =
                    'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzIiIGhlaWdodD0iNzIiIHZpZXdCb3g9IjAgMCA3MiA3MiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik01MS44ODE2IDM3LjYzMjlDNDcuODMzIDM5LjI1NjIgNDMuNDYyOCA0MC4yNTc0IDM4Ljg5MTkgNDAuNTE2OEMzOC4xMDM3IDQwLjU2MTYgMzcuMzA5NCA0MC41ODQzIDM2LjUwOTggNDAuNTg0M0MzNS43MTAyIDQwLjU4NDMgMzQuOTE2IDQwLjU2MTYgMzQuMTI3NyA0MC41MTY4QzI5LjU1NTggNDAuMjU3NCAyNS4xODQ2IDM5LjI1NTcgMjEuMTM1MiAzNy42MzE4QzEyLjYzNzIgMzQuMjIzNyA1LjU1NjA2IDI4LjA3NDggMS4wMDk4MSAyMC4yOTIxQzguMDk1OTIgOC4xNjE0NiAyMS4zNDA0IDAgMzYuNTA5OCAwQzUxLjY3OTIgMCA2NC45MjM3IDguMTYxNDYgNzIuMDA5OCAyMC4yOTIxQzY3LjQ2MzEgMjguMDc1NyA2MC4zODA5IDM0LjIyNTEgNTEuODgxNiAzNy42MzI5WiIgZmlsbD0id2hpdGUiLz4KPHBhdGggZD0iTTIxLjEzNDYgNDAuNzkwOEMyMC4xNTU2IDQwLjM5ODIgMTkuMTk1NCAzOS45NjkyIDE4LjI1NTcgMzkuNTA1NUMxNS4yMDE5IDQxLjYzNTkgMTIuNjIwMiA0NC4yODkyIDEwLjY3NjMgNDcuMzE2M0MxMy45ODA1IDUyLjQ2MTcgMTkuMTI3MSA1Ni41MjY5IDI1LjMwMzQgNTguNzgwMUMyOC4yNDY1IDU5Ljg1MzcgMzEuNDIzNSA2MC41MTU5IDM0Ljc0NjQgNjAuNjg3NUgzOC4yMDlDNDEuNTMxMSA2MC41MTYgNDcuMzcwMSA2My43NzUyIDM4Ljg5MTQgNzEuOTk5OUM0NS4wNjg3IDY5Ljc0NjkgNTguOTc0NiA1Mi40NjIzIDYyLjI3OTEgNDcuMzE2M0M2MC4zNDA3IDQ0LjI5NzggNTcuNzY4MiA0MS42NTEgNTQuNzI1OCAzOS41MjM3QzUzLjc5NyAzOS45ODA5IDUyLjg0ODIgNDAuNDA0MiA1MS44ODEgNDAuNzkxOUM0Ny44MzI0IDQyLjQxNTMgNDMuNDYyMiA0My40MTY1IDM4Ljg5MTQgNDMuNjc1OUMzOC4xMDMxIDQzLjcyMDYgMzcuMzA4OCA0My43NDMzIDM2LjUwOTIgNDMuNzQzM0MzNS43MDk2IDQzLjc0MzMgMzQuOTE1NCA0My43MjA2IDM0LjEyNzEgNDMuNjc1OUMyOS41NTUyIDQzLjQxNjQgMjUuMTg0IDQyLjQxNDggMjEuMTM0NiA0MC43OTA4WiIgZmlsbD0id2hpdGUiLz4KPHJlY3QgeD0iMTkuMzkxNiIgeT0iMTUuMTAxMiIgd2lkdGg9IjM0LjMxMTIiIGhlaWdodD0iMTIuMTM0OCIgcng9IjYuMDY3NDEiIGZpbGw9IiMxNjI1NTAiLz4KPGVsbGlwc2UgY3g9IjQ2LjAwOSIgY3k9IjIxLjEwMTMiIHJ4PSIyLjI0NjU2IiByeT0iMi4yMjQ3MiIgZmlsbD0iIzA0RkVEMSIvPgo8ZWxsaXBzZSBjeD0iMzYuNDc3NyIgY3k9IjUxLjAzMzYiIHJ4PSIyLjI0NjU2IiByeT0iMi4yMjQ3MiIgZmlsbD0iIzE2MjU1MCIvPgo8ZWxsaXBzZSBjeD0iMjcuNDkyOSIgY3k9IjIxLjEwMTMiIHJ4PSIyLjI0NjU2IiByeT0iMi4yMjQ3MiIgZmlsbD0iIzA0RkVEMSIvPgo8ZWxsaXBzZSBjeD0iMjcuNDkyOSIgY3k9IjUxLjAzMzYiIHJ4PSIyLjI0NjU2IiByeT0iMi4yMjQ3MiIgZmlsbD0iIzE2MjU1MCIvPgo8ZWxsaXBzZSBjeD0iNDUuNDY1MiIgY3k9IjUxLjAzMzYiIHJ4PSIyLjI0NjU2IiByeT0iMi4yMjQ3MiIgZmlsbD0iIzE2MjU1MCIvPgo8L3N2Zz4K';
                const USER_AVATAR = '{{ user()?->image_url ?? 'https://i.pravatar.cc/150?u=user' }}';

                // --- Loading State SVGs ---
                const sendIconSVG =
                    `<svg class="w-6 h-6 rtl:scale-x-[-100%]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none"><path d="M4 32L60 4L44 32L60 60L4 32Z" fill="#FFFFFF" /></svg>`;
                const spinnerIconSVG =
                    `<svg class="w-6 h-6 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;


                const scrollToBottom = () => chatContainer.scrollTop = chatContainer.scrollHeight;

                const createMessage = (message, isUser, avatar) => {
                    const wrapper = document.createElement('div');
                    wrapper.className =
                        `flex items-start gap-4 mb-6 chat-message ${isUser ? 'justify-end' : ''}`;

                    const bubble = document.createElement('div');
                    bubble.className =
                        `p-4 rounded-2xl max-w-[80%] sm:max-w-xl ${isUser ? 'bg-blue-500 text-white rounded-br-none rtl:rounded-bl-none' : 'bg-gray-100 text-gray-700 rounded-tl-none rtl:rounded-tr-none'}`;
                    bubble.innerHTML = `<div class="text-base">${message}</div>`;

                    const avatarImg = document.createElement('img');
                    avatarImg.className = 'w-8 h-8 sm:w-10 sm:h-10 rounded-full';
                    avatarImg.src = avatar;

                    if (isUser) {
                        wrapper.append(bubble, avatarImg);
                    } else {
                        wrapper.append(avatarImg, bubble);
                    }

                    chatContainer.append(wrapper);
                    scrollToBottom();
                };

                const createChartMessage = (summary, chartId) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'flex items-start gap-4 mb-6 chat-message';

                    const bubble = document.createElement('div');
                    bubble.className =
                        'p-4 rounded-2xl bg-gray-100 text-gray-700 rounded-tl-none rtl:rounded-tr-none w-full max-w-[80%] sm:max-w-xl';
                    bubble.innerHTML =
                        `<div class="text-base mb-4">${summary}</div><div id="${chartId}" style="width: 100%; height: 300px;"></div>`;

                    const avatarImg = document.createElement('img');
                    avatarImg.className = 'w-8 h-8 sm:w-10 sm:h-10 rounded-full';
                    avatarImg.src = AI_AVATAR;

                    wrapper.append(avatarImg, bubble);
                    chatContainer.append(wrapper);
                    scrollToBottom();
                };

                const showTypingIndicator = () => {
                    const typing = document.createElement('div');
                    typing.id = 'typing-indicator';
                    typing.className = 'flex items-start gap-4 mb-6 chat-message';
                    typing.innerHTML = `
                        <img class="w-8 h-8 sm:w-10 sm:h-10 rounded-full" src="${AI_AVATAR}">
                        <div class="bg-gray-100 p-4 rounded-2xl rounded-tl-none rtl:rounded-tr-none">
                            <div class="typing-indicator"><span></span><span></span><span></span></div>
                        </div>`;
                    chatContainer.append(typing);
                    scrollToBottom();
                };

                const removeTypingIndicator = () => {
                    const el = document.getElementById('typing-indicator');
                    if (el) el.remove();
                };

                const unwrapAnswer = obj => {
                    while (typeof obj === 'object' && obj !== null) {
                        if (obj.answer) obj = obj.answer;
                        else if (obj.formatted_answer) obj = obj.formatted_answer;
                        else break;
                    }
                    return obj;
                };

                const renderEChart = (id, data, type) => {
                    const el = document.getElementById(id);
                    if (!el) return;

                    const labels = data.map(i => i.label);
                    const values = data.map(i => i.value);
                    const chart = echarts.init(el);
                    const isPie = type.toLowerCase() === 'pie';

                    const option = {
                        tooltip: {
                            trigger: isPie ? 'item' : 'axis'
                        },
                        grid: {
                            left: '3%',
                            right: '4%',
                            bottom: '3%',
                            containLabel: true
                        },
                        xAxis: isPie ? null : {
                            type: 'category',
                            data: labels,
                            axisLabel: {
                                rotate: 30
                            }
                        },
                        yAxis: isPie ? null : {
                            type: 'value'
                        },
                        series: [{
                            type: type.toLowerCase(),
                            data: isPie ? data.map(i => ({
                                name: i.label,
                                value: i.value
                            })) : values,
                            label: {
                                show: !isPie,
                                position: 'top',
                                formatter: p => p.value.toLocaleString()
                            }
                        }]
                    };

                    chart.setOption(option);
                    new ResizeObserver(() => chart.resize()).observe(el);
                };

                let prev_session_id = ""; // Declare this outside the function, once

                const getAIResponse = async (question) => {
                    // Do NOT reset prev_session_id here

                    try {
                        const baseUrl = "{{ env('ai_api_url', 'https://assistant.silkysystems.com') }}";

                        const res = await fetch(`${baseUrl}/api/v1/query`, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "Authorization": "Bearer JITbycaiLjuiTsdL19EtxSpdd5cL8XAf51tQIixdFeku67OuCVU4yqtXp9bSlaSY",
                                "system_type": "ERP"

                            },
                            body: JSON.stringify({
                                question,
                                company_id: companyId,
                                session_id: prev_session_id ?? "",
                                system_type: "ERP"

                            })
                        });

                        if (!res.ok) {
                            throw new Error(`API Error: ${res.status} ${res.statusText}`);
                        }

                        const data = await res.json();

                        // Update prev_session_id from response to keep session ongoing
                        prev_session_id = data.session_id || prev_session_id;

                        console.log("AI Response Session ID:", prev_session_id);
                        console.log("AI Response Data:", data);

                        return unwrapAnswer(data);

                    } catch (e) {
                        console.error("AI Response Error:", e);
                        return {
                            error: `Request failed: ${e.message}`
                        };
                    }
                };


                const handleSend = async () => {
                    const msg = userInput.value.trim();
                    if (!msg) return;

                    // --- Start Loading State ---
                    userInput.disabled = true;
                    sendButton.disabled = true;
                    sendButton.innerHTML = spinnerIconSVG;

                    createMessage(msg, true, USER_AVATAR);
                    userInput.value = '';
                    showTypingIndicator();

                    try {
                        const answer = await getAIResponse(msg);
                        removeTypingIndicator();

                        if (answer && answer.error) {
                            createMessage(answer.error, false, AI_AVATAR);
                        } else if (answer && answer.graph && answer.graph_type) {
                            console.log("Rendering chart with data:", answer.graph, "Type:", answer.graph_type);
                            const id = `chart-${Date.now()}`;
                            createChartMessage(answer.summary ||
                                "{{ __('general.visualization_request') }}", id);
                            setTimeout(() => renderEChart(id, answer.graph, answer
                                .graph_type), 50);
                        } else {
                            console.log("Rendering text response:", answer);
                            const text = typeof answer === 'string' ? answer : JSON.stringify(answer,
                                null, 2);
                            createMessage(text.replace(/\n/g, '<br>'), false, AI_AVATAR);
                        }
                    } catch (e) {
                        removeTypingIndicator();
                        createMessage(`An unexpected error occurred: ${e.message}`, false, AI_AVATAR);
                    } finally {
                        // --- End Loading State ---
                        userInput.disabled = false;
                        sendButton.disabled = false;
                        sendButton.innerHTML = sendIconSVG;
                        userInput.focus();
                    }
                };

                // --- Initial Setup ---
                sendButton.innerHTML = sendIconSVG; // Set initial icon
                sendButton.addEventListener('click', handleSend);
                userInput.addEventListener('keypress', e => e.key === 'Enter' && !sendButton.disabled && handleSend());

                createMessage("{{ __('general.ai_how_can_i_help_you') }}", false, AI_AVATAR);
                userInput.focus();
            });
        </script>

        @push('scipts')
            <style>
                .material-icon-svg {
                    width: 24px;
                    height: 24px;
                    display: inline-block;
                    vertical-align: middle;
                    fill: currentColor;
                }
            </style>
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    const iconName = "robot_2";

                    // Your SVG as a string — use backticks for multiline template literal
                    const robot2SVG = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="currentColor">
          <rect x="16" y="16" width="32" height="24" rx="4" />
          <circle cx="24" cy="28" r="3" fill="#fff"/>
          <circle cx="40" cy="28" r="3" fill="#fff"/>
          <line x1="32" y1="8" x2="32" y2="16" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
          <circle cx="32" cy="8" r="3" fill="#FF5722"/>
          <rect x="20" y="40" width="24" height="16" rx="3" />
          <rect x="10" y="40" width="6" height="16" rx="2" />
          <rect x="48" y="40" width="6" height="16" rx="2" />
        </svg>
      `;

                    const icons = document.querySelectorAll("span.material-icons");

                    icons.forEach(el => {
                        if (el.textContent.trim() === iconName) {
                            const wrapper = document.createElement("span");
                            wrapper.innerHTML = robot2SVG;
                            const svg = wrapper.querySelector("svg");
                            if (!svg) return;

                            svg.classList.add("material-icon-svg");

                            // Copy text color classes (like text-purple)
                            el.classList.forEach(cls => {
                                if (cls.startsWith("text-") || cls === "text-white" || cls ===
                                    "text-black") {
                                    svg.classList.add(cls);
                                }
                            });

                            el.replaceWith(svg);
                        }
                    });
                });
            </script>
        @endpush

    </x-slot>
</x-layouts.admin>
