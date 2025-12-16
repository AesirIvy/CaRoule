<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/helper.php";
require_once rpath("/app/models/AccountModel.php");
require_once rpath("/app/models/MessageModel.php");
require_once rpath("/app/models/AdminModel.php");

if (session_status() === PHP_SESSION_NONE) {
        session_start();
}

class PageController
{
        public function home(): void
        {
                include rpath("/app/views/home.php");
        }

        public function registration(): void
        {
                include rpath("/app/views/registration.php");
        }

        public function favorite(): void
        {
                include rpath("/app/views/favorite.php");
        }

        public function admin(): void
        {
                include rpath("/app/views/admin.php");
        }

        public function account(): void
        {
                $accountManager = new AccountManager();
                $account = $accountManager->get_account_info();
                include rpath("/app/views/account.php");
        }

        public function messaging(): void
        {
                $messagingService = new MessagingService();
                $chatLists = [
                        "active" => $this->buildChatEntries($messagingService->get_chat_info($_SESSION["UID"], true)),
                        "inactive" => $this->buildChatEntries($messagingService->get_chat_info($_SESSION["UID"], false)),
                ];
                $conversation = $this->buildConversation($messagingService);
                include rpath("/app/views/messaging.php");
        }

        public function legalNotice(): void
        {
                $controller = new AdminPanel();
                $article_arr = $controller->get_clause("LegalNotice", -1);
                $last_modified = $controller->find_last_modified($article_arr);
                include rpath("/app/views/legal-notice.php");
        }

        public function tos(): void
        {
                $controller = new AdminPanel();
                $article_arr = $controller->get_clause("ToS", -1);
                $last_modified = $controller->find_last_modified($article_arr);
                include rpath("/app/views/tos.php");
        }

        private function buildConversation(MessagingService $messagingService): array|null
        {
                if (!isset($_SESSION["chat"]["id"])) {
                        return null;
                }

                $chatId = $_SESSION["chat"]["id"];
                $interlocutor = $messagingService->get_interlocutor_profile($_SESSION["UID"], $chatId);
                $messages = [];

                foreach ($messagingService->get_chat_content($chatId) as $msg) {
                        $messages[] = [
                                "sender_email" => $msg["sender_email"],
                                "msg_text" => $msg["msg_text"],
                                "send_at" => $msg["send_at"],
                                "attachments" => [
                                        "doc" => $messagingService->get_attachment($msg["id"], "doc"),
                                        "img" => $messagingService->get_attachment($msg["id"], "img"),
                                        "vid" => $messagingService->get_attachment($msg["id"], "vid"),
                                ],
                        ];
                }

                return [
                        "interlocutor" => $interlocutor,
                        "messages" => $messages,
                ];
        }

        private function buildChatEntries(array $rawChats): array
        {
                $entries = [];
                foreach ($rawChats as $chat) {
                        $entries[] = [
                                "id" => $chat["id"],
                                "username" => $chat["username"],
                                "class" => $chat["is_active"] ? "chat-select" : "chat-select hidden",
                        ];
                }

                return $entries;
        }
}
