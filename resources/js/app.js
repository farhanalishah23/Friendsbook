// window.Echo.private(`chat.${authUserId}`)
//     .listen('.ChatMessageSent', (e) => {
//         console.log('📥 Message received:', e);
        
//         // Check if current chat is open
//         if ($('#chat-box-message').length && parseInt($('#chat-box-message').data('receiver-id')) === e.sender.id) {
//             appendMessageToChatBox(e.message, e.sender);
//         } else {
//             // Optional: show unread count / toast etc
//         }
//     });

// function appendMessageToChatBox(message, sender) {
//     const html = `
//         <div class="flex gap-3">
//             <img src="${sender.avatar}" class="w-9 h-9 rounded-full shadow" />
//             <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery">
//                 ${message.message}
//             </div>
//         </div>
//     `;
//     $('#chat-box-message').append(html);
//     $('#chat-box-message').scrollTop($('#chat-box-message')[0].scrollHeight);
// }