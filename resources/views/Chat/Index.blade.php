@extends('layouts.admin')
@section('content')
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
    .user_image {
        width: 40px;
        height: 40px;
        background-size: cover;
        background-position: center;
        border-radius: 50%;
    }

    .send_messages {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 15px;
    }

    .send_messages .msg-bubble {
        background-color: #dcf8c6;
        border-radius: 10px;
        max-width: 70%;
        padding: 10px;
        display: flex;
        align-items: center;
    }

    .send_messages .user_image {
        margin-left: 10px;
    }

    .received_messages {
        display: flex;
        justify-content: flex-start;
        margin-bottom: 15px;
    }

    .received_messages .msg-bubble {
        background-color: #fff;
        border-radius: 10px;
        max-width: 70%;
        padding: 10px;
        display: flex;
        align-items: center;
    }

    .received_messages .user_image {
        margin-right: 10px;
    }

    .card-body {
        overflow-y: auto;
        max-height: calc(100vh - 150px);
    }

    .users-list {
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .user-item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        cursor: pointer;
    }

    .user-item:hover {
        background-color: #e6e6e6;
    }

    .user-item p {
        margin-left: 10px;
        font-weight: bold;
    }

    .user-item .user_image {
        width: 30px;
        height: 30px;
        background-size: cover;
        background-position: center;
        border-radius: 50%;
        margin-right: 10px;
    }

    .user-item.active {
        background-color: #007bff;
        color: #fff;
    }

    .chat-date {
        text-align: center;
        margin: 15px 0;
        color: #777;
        font-size: 12px;
    }
</style>

<div class="container">
    <br>
    <div class="row">
        <div class="col-md-2">
            <div class="users-list">
                @foreach ($users as $user)
                    <div class="user-item" id="{{ $user->id }}" onclick="selectUser({{ $user->id }})">
                        <div class="user_image" style="background-image: url('{{ $user->avatar ? asset('Profile/' . $user->avatar) : asset('assets/admin/img/user.png') }}')"></div>
                        <p>{{ $user->username }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <p>Daadigital</p>
                </div>
                <div class="card-body"></div>
                <div class="card-footer">
                    <input type="text" class="form-control" id="messageInput" placeholder="Enter your message...">
                    <button type="button" onclick="sendMessage()" class="btn btn-success" id="sendButton">Send</button>
                    <input type="file" id="imageUpload" accept="image/*" style="display:none;">
                    <button type="button" onclick="document.getElementById('imageUpload').click();" class="btn btn-info">Upload Image</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var userID = null;
    var newMessages = null;

    $("#messageInput").on('keypress', function(e) {
        if (e.which === 13) {
            sendMessage();
        }
    });

    function sendMessage() {
        $.ajax({
            type: 'post',
            url: '{{ URL('send-message') }}',
            data: {
                '_token': "{{ csrf_token() }}",
                'message': $("#messageInput").val(),
                'user': userID,
            },
            success: function(data) {
                addMessageToBoard(data);
            }
        });
        $("#messageInput").val('');
    }

    function selectUser(userId) {
        $(".user-item").removeClass("active");
        $(`#${userId}`).addClass("active");
        $(".card-body").empty();
        userID = userId;
        getChatHistory();
        setupEventSource();
    }

    function getChatHistory() {
        $(".card-body").empty();

        $.ajax({
            type: 'get',
            url: '{{ URL('communication-history') }}',
            data: {
                'userID': userID
            },
            success: function(data) {
                let lastDate = null;
                data.forEach(function(message) {
                    let messageDate = new Date(message.created_at).toLocaleDateString();
                    if (lastDate !== messageDate) {
                        let displayDate = messageDate === new Date().toLocaleDateString() ? "Today" :
                                         messageDate === new Date(Date.now() - 864e5).toLocaleDateString() ? "Yesterday" :
                                         messageDate;
                        $(".card-body").append(`<div class="chat-date">${displayDate}</div>`);
                        lastDate = messageDate;
                    }
                    addMessageToBoard(message);
                });
            }
        });
    }

    function addMessageToBoard(message) {
        let time = new Date(message.created_at).toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true // Enables AM/PM format
        });
        let messageContent;

        if (message.message_type === 'text') {
            messageContent = message.message;
        } else if (message.message_type === 'attachment') {
            let imageUrl = `{{ URL::asset('/') }}${message.message}`;
            messageContent = `
                <img style="width:250px" src="${imageUrl}" />
                <a href="${imageUrl}" download class="btn btn-sm btn-link">Download</a>
            `;
        }
        let userAvatar = (message.send_to === currentUserId) ? currentUserAvatar :
                         (message.sender && message.sender.avatar) ? `${baseUrl}${slash}${message.sender.avatar}` :
                         defaultAvatar;

        if (message.send_by == {{ Auth::user()->id }}) {
            $(".card-body").append(`
                <div class="send_messages">
                    <div class="msg-bubble">
                        <div class="msg-text">
                            ${messageContent}
                        </div>
                        <small style="color:blue; display:block; margin-top: 5px;">${time}</small>
                    </div>
                    <div class="user_image" style="background-image:url('${userAvatar}')"></div>
                </div>
            `);
        } else {
            $(".card-body").append(`
                <div class="received_messages">
                    <div class="user_image" style="background-image: url('${userAvatar}')"></div>
                    <div class="msg-bubble">
                        <div class="msg-text">
                            ${messageContent}
                        </div>
                        <small style="color:blue; display:block; margin-top: 5px;">${time}</small>
                    </div>
                </div>
            `);
        }
    }

    function setupEventSource() {
        if (newMessages) {
            newMessages.close();
        }
        if (userID) {
    newMessages = new EventSource(`{{ URL('/get-new-messages') }}/${userID}`);
    newMessages.onmessage = function(event) {
        let message = JSON.parse(event.data);
        
        // Add the message to the chat board
        addMessageToBoard(message.item);

        // Show an IzziToast notification for the new message
        iziToast.show({
            title: 'New Message',
            message: message.item, // Assuming 'content' is the message text
            position: 'topRight', // You can change this to your preferred position
            timeout: 5000, // Auto-hide after 5 seconds
            color: 'blue', // You can customize the color
            icon: 'fa fa-envelope', // You can set a custom icon
            balloon: true, // Makes the toast look like a speech bubble
            close: false, // Disable the close button if desired
        });
    };
}

    }

    document.addEventListener('DOMContentLoaded', function () {
        var userItems = document.querySelectorAll('.user-item');
        if (userItems.length === 1) {
            // Automatically select the user if there's only one
            selectUser(userItems[0].id);
        }
    });
</script>
<script>
    // Pass the current user's ID and avatar URL to JavaScript
    const currentUserId = "{{ Auth::user()->id }}";
    const currentUserAvatar = "{{ asset('Profile/' . Auth::user()->avatar) }}";
    const baseUrl = "{{ asset('Profile/') }}";
    const defaultAvatar = "{{ asset('assets/admin/img/user.png') }}";
    const slash = '/';
</script>
@endsection
