let lastMsgTimestamp = Date.now()

window.onload = (event) => {
	manageViewConflict()
}

window.onresize = (event) => {
	manageViewConflict()
}

function chatActivitySwitch(self, activity)
{
	if (self.className == "selected") return
	const chatBanner = document.getElementById("chatBanner")
	for (const button of chatBanner.children) {
		button.classList.toggle("selected")
	}
	chatArr = document.getElementsByClassName("chat-select")
	for (const chat of chatArr)
	{
		chat.classList.toggle("hidden")
	}
}

function leaveConversation() {
	document.getElementById("chatContainer").style.display = "flex"
	document.getElementById("chatConversation").style.display = "none"
}

function manageViewConflict() {
	if (window.innerWidth > 640) {
		if (document.getElementById("inbox").children[0].innerText == "Pas de conversation en cours") { return }

		// remove button useful only on small as channel list is always opened on wide device
		const inboxHeader = document.getElementById("inboxHeader")
		if (inboxHeader.children[0].tagName.toLowerCase() == "button") {
			inboxHeader.children[0].remove()
		}
		return
	}
	if (document.getElementById("inbox").children[0].innerText == "Pas de conversation en cours") {
		leaveConversation()
		return
	}
	const inboxHeader = document.getElementById("inboxHeader")
	if (inboxHeader.children[0].tagName.toLowerCase() == "button") { return }
	const quitButton = document.createElement("button")
	quitButton.setAttribute("onclick", "leaveConversation()")
	const quitButtonIcon = document.createElement("img")
	quitButtonIcon.setAttribute("class", "icon")
	quitButtonIcon.setAttribute("src", "/asset/image/icon/quit.svg")
	quitButton.appendChild(quitButtonIcon)
	inboxHeader.insertBefore(quitButton, inboxHeader.children[0])
	const inputMessage = document.getElementById("inputMessage")
	inputMessage.placeholder = "Message..."
}

function scaleHeight(element) {
	element.style.height = 'auto'
	element.style.height = element.scrollHeight - 5 + "px"
}

function unrollSendOption()
{
	div = document.getElementById("inputOption");
	div.classList.toggle("hidden");
}

async function getLastMsgTimestamp() {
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

	const text = document.getElementById("inputMessage").value.trim();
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
	await fetch("/message/chat", {
		method: "POST",
		headers: {"Content-Type": "application/x-www-form-urlencoded"},
		body: `chat_id=${chatID}&chat_username=${chatUsername}`
	});
	await getLastMsgTimestamp();
	location.reload();
}

async function checkForInboxUpdate() {
	if (lastMsgTimestamp <= await getLastMsgTimestamp()) {
		location.reload();
	}
}

setInterval(checkForInboxUpdate, 5000);
