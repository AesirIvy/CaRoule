<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class AdService {
	private mysqli $con;

	public function __construct() {
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
		if ($this->con->connect_error) {
			die("[ALERT] MySQL connection failed: {$this->con->connect_error}");
		}
		$this->con->set_charset("utf8mb4");
	}

	/**
	 * @return array{items: array<int, array>, total: int, page: int, perPage: int}
	 */
	public function search(array $filters, string $sort, int $page, int $perPage): array {
		$page = max(1, $page);
		$perPage = max(1, min(48, $perPage));
		$offset = ($page - 1) * $perPage;

		$where = [];
		$params = [];
		$types = "";

		// body_type (sedan, hayon, suv, ...)
		if (!empty($filters["body_type"])) {
			$where[] = "a.body_type = ?";
			$types .= "s";
			$params[] = $filters["body_type"];
		}

		// make
		if (!empty($filters["make"])) {
			$where[] = "a.make = ?";
			$types .= "s";
			$params[] = $filters["make"];
		}

		// model
		if (!empty($filters["model"])) {
			$where[] = "a.model = ?";
			$types .= "s";
			$params[] = $filters["model"];
		}

		// price range (new_price sinon original_price)
		if (isset($filters["min_price"]) && $filters["min_price"] !== "") {
			$where[] = "COALESCE(a.new_price, a.original_price) >= ?";
			$types .= "i";
			$params[] = (int)$filters["min_price"];
		}
		if (isset($filters["max_price"]) && $filters["max_price"] !== "") {
			$where[] = "COALESCE(a.new_price, a.original_price) <= ?";
			$types .= "i";
			$params[] = (int)$filters["max_price"];
		}

		// used
		if (isset($filters["is_used"]) && $filters["is_used"] !== "") {
			$where[] = "a.is_used = ?";
			$types .= "i";
			$params[] = (int)$filters["is_used"];
		}

		// fuel
		if (!empty($filters["fuel_type"])) {
			$where[] = "a.fuel_type = ?";
			$types .= "s";
			$params[] = $filters["fuel_type"];
		}

		// transmission
		if (!empty($filters["transmission"])) {
			$where[] = "a.transmission = ?";
			$types .= "s";
			$params[] = $filters["transmission"];
		}

		// Recherche par mot-clé
if (!empty($filters["q"])) {
	$where[] = "(
		LOWER(a.make) LIKE ?
		OR LOWER(a.model) LIKE ?
		OR LOWER(a.description) LIKE ?
		OR LOWER(a.color) LIKE ?
		OR LOWER(a.fuel_type) LIKE ?
		OR LOWER(a.engine_type) LIKE ?
		OR LOWER(a.transmission) LIKE ?
	)";
	$types .= "sssssss";
	$kw = "%" . $filters["q"] . "%";

	$params[] = $kw; // make
	$params[] = $kw; // model
	$params[] = $kw; // description
	$params[] = $kw; // color
	$params[] = $kw; // fuel_type
	$params[] = $kw; // engine_type
	$params[] = $kw; // transmission
}


		$whereSql = $where ? ("WHERE " . implode(" AND ", $where)) : "";

		// TRI
		$orderBy = "a.id DESC";
		switch ($sort) {
			case "price_asc":
				$orderBy = "COALESCE(a.new_price, a.original_price) ASC";
				break;
			case "price_desc":
				$orderBy = "COALESCE(a.new_price, a.original_price) DESC";
				break;
			case "km_asc":
				$orderBy = "a.mileage ASC";
				break;
			case "km_desc":
				$orderBy = "a.mileage DESC";
				break;
		}

		// TOTAL
		$sqlCount = "SELECT COUNT(DISTINCT a.id) AS total
			FROM Ad a
			LEFT JOIN Picture p ON p.ad_id = a.id
			$whereSql";

		$stmt = $this->con->prepare($sqlCount);
		if ($types !== "") {
			$stmt->bind_param($types, ...$params);
		}
		$stmt->execute();
		$total = (int)($stmt->get_result()->fetch_assoc()["total"] ?? 0);

		// DATA : 1 image/annonce (MIN(path) = cover)
		$sql = "SELECT
				a.id, a.make, a.model, a.description,
				a.original_price, a.new_price,
				a.is_used, a.mileage, a.fuel_type, a.transmission,
				a.body_type, a.engine_type,
				COALESCE(MIN(p.path), '/asset/image/cars/car.png') AS image_path
			FROM Ad a
			LEFT JOIN Picture p ON p.ad_id = a.id
			$whereSql
			GROUP BY a.id
			ORDER BY $orderBy
			LIMIT ? OFFSET ?";

		$stmt2 = $this->con->prepare($sql);

		$types2 = $types . "ii";
		$params2 = array_merge($params, [$perPage, $offset]);
		$stmt2->bind_param($types2, ...$params2);

		$stmt2->execute();
		$items = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

		return [
			"items" => $items,
			"total" => $total,
			"page" => $page,
			"perPage" => $perPage
		];
	}
}
