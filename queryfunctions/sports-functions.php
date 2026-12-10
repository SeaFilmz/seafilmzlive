<?php
  function sportsTeamsSeattleQuery($city) {
    global $newConnection;

    // 2. Perform database query
    $query = $newConnection->prepare("SELECT * FROM `sports_teams` WHERE team_name LIKE ?");

    $city = "Seattle%";
		$query->bind_param("s", $city);
    $query->execute();

    //Result variable with an error check
    $result = $query->get_result()
      or die("Database query failed.");

    return $result;
	}
?>