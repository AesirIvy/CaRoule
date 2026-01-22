<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
require_once rpath("/app/model/AdService.php");

class SearchController {
	private AdService $adService;

	public function __construct() {
		$this->adService = new AdService();
	}

	public function results() {
		// /search/results?body_type=hayon&sort=price_asc&page=1
		$filters = [
			"body_type" => $_GET["body_type"] ?? "sedan",
			"make" => $_GET["make"] ?? "",
			"model" => $_GET["model"] ?? "",
			"min_price" => $_GET["min_price"] ?? "",
			"max_price" => $_GET["max_price"] ?? "",
			"is_used" => $_GET["is_used"] ?? "",
			"fuel_type" => $_GET["fuel_type"] ?? "",
			"transmission" => $_GET["transmission"] ?? "",
			"q" => trim($_GET["q"] ?? ""), // 👈 AJOUT
		];

		$sort = $_GET["sort"] ?? "popular";
		$page = (int)($_GET["page"] ?? 1);
		$perPage = 12;

		$data = $this->adService->search($filters, $sort, $page, $perPage);

		require rpath("/app/view/search/results.php");
	}
}
