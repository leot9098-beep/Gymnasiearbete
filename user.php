<?php
session_start();
require_once 'functions.php';
require_once 'sessioncheck.php';
require_once 'bancheck.php';
$uid = getUserID();
$error = false;
if (isset($_POST['submit'])) {
    if (
        isset($_POST['username'])
        && isset($_POST['password'])
    ) {
        $username = filter_input(
            INPUT_POST,
            "username",
            FILTER_SANITIZE_FULL_SPECIAL_CHARS
        );
        $password = filter_input(
            INPUT_POST,
            "password",
            FILTER_SANITIZE_FULL_SPECIAL_CHARS
        );
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);


        $validUser = array('uid' => $uid, 'username' => $username);
        $localuser = $_SERVER['REMOTE_ADDR'];

        if ($username != "" && $password != "") {
            // print_r($validUser);
            if (updateUser($username, $hashed_password, $localuser, $uid)) {
                $_SESSION['username'] = $username;
                header("Location: profile.php");
            } else {
                $error = true;
            }
        }
    } else {
        $error = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book of Whos - Profile</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    <link rel="icon" type="image/png" href="assets/icon.png">
</head>

<body>
    <!--NAVBAR OCH TITEL-->
    <div class="sidenavbar">
        <div class="quicknav">
            <a class="flexnav" href="forum.php"> <img src="assets/Forum.png">
                <span>Forum</span></a>
        </div>
        <div class="quicknav">
            <a class="flexnav" href="upload.php"> <img src="assets/Upload.png">
                <span>Upload</span></a>
        </div>
        <div class="quicknav">
            <a class="flexnav" href="gallery.php"> <img src="assets/Gallery.png">
                <span>Gallery</span></a>
        </div>
        <div class="quicknav">
            <a class="flexnav" href="index.php"> <img src="assets/Book of whos - Title.png"></a>
        </div>
        <div class="quicknav">
            <a class="flexnav" href="members.php"> <img src="assets/Members.png">
                <span>Members</span></a>
        </div>
        <div class="quicknav">
            <a class="flexnav" href="rules.php"> <img src="assets/Questionmark.png">
                <span>Rules</span></a>
        </div>
        <div class="quicknav"><?php if (!isset($_SESSION['username'])) { ?>

                <a class="flexnav" href="login.php"> <img src="assets/Profile.png">
                    <span>Login</span></a>

            <?php } else { ?>
                <a class="flexnav" href="user.php"> <img src="assets/Profile.png">
                    <span>Profile</span></a>
            <?php } ?>
        </div>
    </div>



    <div id="container">
        <div id="ProfileView">
            <?php
            $username = $_SESSION['username'];
            echo '<img class="small-profile" src="avatars/' . getAvatar(getUserID()) . '" alt="Profile" width="256" height="256">';
            $uid = getUserID();
            echo '<h1> Username: ' . $_SESSION['username'] . '</h1>';
            echo '<hr size="3px" style=" background-color:white; border:none;  dashed" >';
            echo '<p>Fellow Member since: ' . userCreatedTimeAgo($username) . '</p>';
            echo '<p>Uploads: </p>';
            echo "<p>User id: $uid</p>";
            echo '<p>Status: ' . rand(-1000, 1000) . ' Social Credit </p>';
            echo '<p>ZZZ Pulls (not permanent): ' . rand(-100, 100) . ' pulls </p>';
            if ($error) {
                echo "<p>error " . "$error" . "</p>";
            }
            ?>
            <div id="ProfileEnd">
                <div class="nav"><a href="profile.php">[Edit user]</a></div>
                <div class="nav"><a href="logout.php">[Log Out]</a></div>
            </div>
        </div>


        <div id="ProfileEdit"> <!--TEST-->
            <form class="Searcharea">
                <input type="text" id="search" name="search" placeholder="Search post..." />
                <input id="search_button" type="submit" value="" />

            </form>
            <h1>Your post:</h1>
            <?php
            require_once 'functions.php';
            echo '<div class="gallery-container">';
            foreach (getGalleryImages() as $image) {
                echo '<div class="gallery-item">';
                echo '<a href="view.php?pid=' . $image['pid'] . '"><div class="gallery-image" style="background-image: url(\'thumbnail/' . $image['thumbname'] . '\');"></div></a>';
                echo '<button id="options-button-' . $image['pid'] . '" class="gallery-options-button" onclick="viewImageOptions(' . $image['pid'] . ')">···</button>';
                echo '<div class="gallery-options" id="options-' . $image['pid'] . '">';
                echo '<button id="upvote-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="upvoteImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/up.png\');"></div></button>';
                echo '<button id="downvote-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="downvoteImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/down.png\');"></div></button>';
                echo '<button id="favorite-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="favoriteImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/star.png\');"></div></button>';
                echo '<button id="react-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="reactToImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/react.png\');"></div></button>';
                echo '<button id="report-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="reportImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/flag.png\');"></div></button>';
                echo '<button id="edit-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="editImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/edit.png\');"></div></button>';
                echo '<button id="delete-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="deleteImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/trash.png\');"></div></button>';
                echo '<button id="moderate-button-' . $image['pid'] . '" class="gallery-suboptions-button" onclick="moderateImage(' . $image['pid'] . ')"><div class="gallery-suboptions-icon" style="background-image: url(\'assets/hammer.png\');"></div></button>';
                echo '</div>';
                echo '<div class="gallery-info">';
                echo '<div class="gallery-info-top">';
                echo '<p class="gallery-title">' . $image['title'] . '</p>';
                echo '</div>';
                echo '<div class="gallery-info-bottom">';
                echo '<a class="gallery-username" href="user.php?username=' . $image['username'] . '"><div class="smaller-profile" style="background-image: url(\'avatars/' . getAvatar(getUserID()) . '\');"></div> <span>' . $image['username'] . '</span></a>';
                echo '<p class="gallery-time">' . timeAgo($image['time']) . '</p>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            echo '</div>';
            ?>




        </div>



</body>

<style>
    #container {
        display: grid;
        grid-template-columns: 1fr 2fr;
        min-height: 800px;

    }

    #ProfileView {
        background: rgba(104, 104, 104, 0.8);
        padding: 40px;

    }

    #ProfileEdit {
        background: rgba(45, 45, 45, 0.8);
        padding: 40px;
    }


    #ProfileEnd {
        margin-top: 60px;
    }


    .superman {
        display: flex;
        flex-wrap: wrap;
        border: 0;
        outline: 0;
        flex: 1;
        min-width: 140px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: small;
        background: rgba(75, 75, 75, 0.5);
        color: white;
        padding: 10px;
    }
</style>

</html>