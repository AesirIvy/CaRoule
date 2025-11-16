let currentChatActivity = "active"

function chatActivitySwitch(activity)
{
	if (activity == currentChatActivity) return;
	currentChatActivity = activity;
	chatArr = document.getElementsByClassName("chat-select");
	for (chat of chatArr)
	{
		chat.classList.toggle("hidden");
	}
}

function toggleChatView(button)
{
	container = document.getElementsByTagName("main")[0];
	chat = document.getElementById("chat");
	if (chat.classList.toggle("hidden")) {
		button.innerHTML = ">";
		container.style.gridTemplateColumns = "auto 1fr";
	} else {
		button.innerHTML = "<";
		container.style.gridTemplateColumns = "20% 80%";
	}
}

function unrollSendOption()
{
	div = document.getElementById("input-option");
	div.classList.toggle("hidden");
}

async function populateInbox(chatID, chatUsername)
{
	const response = await fetch("/message/populate", {
		method: "POST",
		headers: {"Content-Type": "application/x-www-form-urlencoded"},
		body: `chat_id=${chatID}&chat_username=${chatUsername}`
	});
	location.reload();
}

async function sendMessage()
{
	text = document.getElementById("input-message").value;
	const response = await fetch("/message/add", {
		method: "POST",
		headers: {"Content-Type": "application/x-www-form-urlencoded"},
		body: `text=${text}`
	});
	location.reload();
}
