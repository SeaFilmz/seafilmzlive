<!--link to the start of a seafilmz general webpage template-->
<?php
  require_once 'new_db_connection.php';

  // 3. Use returned data (if any)
    $title = "Sports - SeaFilmz";
    $mDesc = "Sports Teams in Seattle, Washington";
    $ogTitle = "Seattle Sports - SeaFilmz";
    $ogURL = 'https://seafilmz.com/sports';
    $schemaType = 'CollectionPage';
    $body = "MainBody";
    require_once 'templates/main-page-structure.php';
    headerTemp();
?>

  <h2 class="SportsTeamHeader">Professional Sports Teams in Seattle</h2>

<?php
	require_once 'queryfunctions/sports-functions.php';

  $results = sportsTeamsSeattleQuery("Seattle%");

	if ($results) {
    while ($sportsTeams = mysqli_fetch_assoc($results)) {
  ?>

      <div class="SportsTeamName">
        <a href="<?= htmlspecialchars($sportsTeams["sports_teams_page_link"]); ?>">
          <?= htmlspecialchars($sportsTeams["team_name"]); ?>
        </a>
      </div>

	  <?php
	  }
  }
?>

<?php
  // footer display function
  footerTemp();
?>