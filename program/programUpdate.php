<?php
    require_once("data/db.php");
    session_start();
    session_regenerate_id();

    $programID = $_GET['progid'];

    $dbStatement = $db->prepare(
        "SELECT * FROM programs WHERE progid = :programID"
    );
    $dbStatement->execute(['programID' => $programID]);
    $program = $dbStatement->fetch();
?>
<h1>Program Update</h1>
<span>
    <?php echo $_SESSION['messages']['updateSuccess'] ?? null; ?>
    <?php echo $_SESSION['messages']['updateError'] ?? null; ?>
</span>
<form action="index.php?section=program&page=processProgramChanges" method="post">
    <table>
        <tr>
            <td style="width: 10em;">Program ID:</td>
            <td style="width: 30em;">
                <input type="text" id="programID" name="programID"
                       value="<?php echo $program['progid']; ?>"
                       readonly class="data-input">
            </td>
        </tr>

        <tr>
            <td>Program Full Name:</td>
            <td>
                <input type="text" id="programFullName" name="programFullName"
                       value="<?php echo $program['progfullname']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['programFullName'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>Program Short Name:</td>
            <td>
                <input type="text" id="programShortName" name="programShortName"
                       value="<?php echo $program['progshortname']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['programShortName'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <button type="submit" name="saveChanges" class="btn">
                    Update Program Entry
                </button>

                <button type="submit" name="clearChanges" class="btn">
                    Reset Form
                </button>

                <a href="index.php?section=program&page=programList"
                   class="btn btn-danger">
                    Exit
                </a>
            </td>
        </tr>
    </table>
</form>