<?php
	$servername = "localhost";
	$username = "bssqatar_assess";
	$password = "IEvF]iU]@(cZ";
	$dbname = "bssqatar_assess";

	exit();
	// Create connection
	$conn = new mysqli($servername, $username, $password, $dbname);
	// Check connection
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	$sql = "SELECT response_id, `emp_code`, `form_response`,`closing_date_id` FROM `form_response` WHERE `created_at` BETWEEN '2021-01-01 01:09:16.000000' AND '2021-12-31 01:09:16.000000' ORDER BY `form_response`.`created_at` ASC";
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
		// output data of each row
		$count = 0;
		while ($row = $result->fetch_assoc()) {
			$formResponse = json_decode($row['form_response'], true);
			foreach ($formResponse as $key => $response) {
				if (isset($response['points'])) {
					$objectives = $response['points'];

					$endObjectiveRating = 0;
					$finalObjectiveRating = 0;
					foreach ($objectives as $point) {
						$objectiveId = $point['id'];

						$endYearRating = $point['end_year_rating'];
						$finalYearRating = $point['final_year_rating'];

						$stmt = $conn->prepare("SELECT * FROM objectives WHERE objective_id = ? LIMIT 1");
						$stmt->bind_param('s', $objectiveId);

						$stmt->execute();

						$weight = $stmt->get_result()->fetch_object()->weight;

						$weight = floatval($weight);
						$percentage = ($weight / 100);

						$endObjectiveRating += floatval($endYearRating) * $percentage;
						$finalObjectiveRating += floatval($finalYearRating) * $percentage;
					}

					$endObjectiveRating = round($endObjectiveRating);
					$finalObjectiveRating = round($finalObjectiveRating);

					$formResponse[$key]['end_year_rating'] = $endObjectiveRating;
					$formResponse[$key]['final_year_rating'] = $finalObjectiveRating;
				}
			}


			$updateRow = $conn->prepare("UPDATE form_response SET form_response = ? WHERE response_id = ?");
			$updateRow->bind_param('ss', json_encode($formResponse), $row['response_id']);

			if ($updateRow->execute() === TRUE) {
				$count++;
				//echo "Record updated successfully";
			} else {
				echo '<pre>';
				echo "Error updating record: " . $row['response_id'];
			}


		}
	} else {
		echo "0 results";
	}

	$conn->close();
?>
