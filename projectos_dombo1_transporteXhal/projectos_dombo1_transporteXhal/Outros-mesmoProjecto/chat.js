$(document).ready(function () {
    function loadChat() {
        $.get("chat.php", function (data) {
            const messages = JSON.parse(data);
            $("#chat-messages").html("");
            messages.forEach(msg => {
                $("#chat-messages").append(`<p><strong>${msg.user}:</strong> ${msg.message}</p>`);
            });
        });
    }

    $("#send-chat").on("click", function () {
        const message = $("#chat-text").val();
        if (message.trim() !== "") {
            $.post("chat.php", { message: message, user: "Usuário" }, function () {
                $("#chat-text").val("");
                loadChat();
            });
        }
    });

    setInterval(loadChat, 3000);
});

