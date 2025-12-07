let currentChatActivity = "active"
let lastMsgTimestamp = Date.now()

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

async function populateInbox() {
	const response = await fetch("/message/getLastMsgTimestamp", { method: "GET" });
	json = await response.json();
	return Date.parse(json.send_at);
}

async function sendMessage()
{
	function appendFile(type, inputID) {
		const input = document.getElementById(inputID)
		if (input.files.length > 0) {
			for (let i = 0; i < input.files.length; i++) {
				formData.append(type, input.files[i]);
			}
			isEmpty = false;
		}
	}

	const formData = new FormData();
	let isEmpty = true;

	const text = document.getElementById("input-message").value.trim();
	if (text) {
		formData.append("txt", text);
		isEmpty = false;
	}

	appendFile("doc[]", "input-document")
	appendFile("img[]", "input-image")
	appendFile("vid[]", "input-video")

	if (isEmpty) {
		return;
	}

	const response = await fetch("/message/add", {
		method: "POST",
		body: formData
	});
	location.reload();
}

async function syncChatSession(chatID, chatUsername)
{
	await fetch("/session/chat", {
		method: "POST",
		headers: {"Content-Type": "application/x-www-form-urlencoded"},
		body: `chat_id=${chatID}&chat_username=${chatUsername}`
	});
	await populateInbox();
	location.reload();
}

async function checkForInboxUpdate() {
	if (lastMsgTimestamp <= await populateInbox()) {
		location.reload();
	}
}

setInterval(checkForInboxUpdate, 5000);
