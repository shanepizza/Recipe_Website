
<?php



$recipeInfo = '';



if (isset($conn) && $conn instanceof mysqli) {
	$recipeId = $recipe_id ?? ($_GET['recipe_id'] ?? null);

	if ($recipeId !== null && filter_var($recipeId, FILTER_VALIDATE_INT) !== false) {
		$stmt = $conn->prepare(
			'SELECT Recipe_info FROM recipe_website.recipes WHERE ID = ? LIMIT 1'
		);

		if ($stmt) {
			$stmt->bind_param('i', $recipeId);
			if ($stmt->execute()) {
				$stmt->bind_result($recipeInfo);
				if ($stmt->fetch()) {
					echo '<p>' . htmlspecialchars($recipeInfo ?? '', ENT_QUOTES, 'UTF-8') . '</p>';
				}
			}
			$stmt->close();
		}
	}
}
?>
