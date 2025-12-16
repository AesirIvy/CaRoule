<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/helper.php";
require_once rpath("/app/models/AccountModel.php");

class AccountController
{
    private AccountManager $accountManager;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $this->accountManager = new AccountManager();
    }

    public function modify(string $field, string $datum): void
    {
        $this->accountManager->modify_account_info($field, $datum);
    }

    public function updateProfilePicture(): void
    {
        $uploadedFile = $this->handleUpload();
        $this->accountManager->update_profile_picture($uploadedFile);
    }

    private function handleUpload(): string
    {
        if (empty($_FILES['img']['name'])) {
            return "";
        }

        $userDir = "user/{$_SESSION['UID']}/image";
        if (!is_dir($userDir)) { mkdir($userDir, 0775, true); }

        $tmpName = $_FILES['img']['tmp_name'];
        if ($_FILES['img']['error'] !== UPLOAD_ERR_OK) {
            return "";
        }

        $fileName = uniqid(more_entropy: true) . '_' . $_FILES['img']['name'];
        if (move_uploaded_file($tmpName, "$userDir/$fileName")) {
            return $fileName;
        }

        return "";
    }
}
