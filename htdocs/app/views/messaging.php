<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/global.php";
?>

<link rel="stylesheet" href="/source/style/messaging.css">
<script async src="/source/script/messaging.js"></script>

<?php include rpath("/source/hypertext/header.html") ?>

<title>ÇaRoule | Messagerie</title>

<main>
<div id="chatContainer">
        <div id="chat">
                <div class="chat-banner">
                        <button onclick="chatActivitySwitch('active')">Active</button>
                        <button onclick="chatActivitySwitch('inactive')">Fermée</button>
                </div>
                <div id="chatList">
                        <?php
                        foreach (["active", "inactive"] as $state) {
                                foreach ($chatLists[$state] ?? [] as $chat) {
                                        echo "<button class='{$chat["class"]}' onclick=\"syncChatSession('{$chat["id"]}', '{$chat["username"]}')\">{$chat["username"]}</button>";
                                }
                        }
                        ?>
                </div>
        </div>
</div>
<div id="chatConversation">
<?php
if ($conversation === null) {
        include rpath("/source/hypertext/convholder.html");
} else {
        echo "<div id='inboxHeader'>";
        [$class, $src] = manageProfileDisplay($conversation["interlocutor"]["email"], $conversation["interlocutor"]["pp_path"], $conversation["interlocutor"]["is_company"]);
        echo "<img class='{$class}' alt='interlocutor profile picture' src='{$src}'>";
        echo "<p>{$_SESSION["chat"]["username"]}</p>";
        echo "</div>";
        echo "<div id='inbox'>";
        foreach ($conversation["messages"] as $msg) {
                $container = $msg["sender_email"] === $_SESSION["UID"] ? "self" : "external";
                echo "<div class='{$container}'><div class='MMS'>";
                foreach ($msg["attachments"]["doc"] as $attachment) {
                        echo "<a download href='/user/{$msg["sender_email"]}/document/{$attachment["name"]}'>";
                        echo "<img class='icon' src='/asset/image/icon/document.svg' alt='{$attachment["name"]}'></a>";
                }
                foreach ($msg["attachments"]["img"] as $attachment) {
                        echo "<img src='/user/{$msg["sender_email"]}/image/{$attachment["name"]}' alt='{$attachment["name"]}'>";
                }
                foreach ($msg["attachments"]["vid"] as $attachment) {
                        echo "<video controls>";
                        echo "<source src='/user/{$msg["sender_email"]}/video/{$attachment["name"]}'>";
                        echo "</video>";
                }
                if ($msg["msg_text"]) {
                        echo nl2br("<p>{$msg["msg_text"]}</p>");
                }
                echo "<p class='timestamp'>{$msg["send_at"]}</p>";
                echo "</div></div>";
        }
        echo "</div>";
}
include rpath("/source/hypertext/chat-bar.html");
?>
</div>
</main>
