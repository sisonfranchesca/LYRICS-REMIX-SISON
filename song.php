<!--Name: Franchesca Zyreen Sison-->
<!--WD201-->

<?php
    $title = "Old Love";
    $artist = "Yuji and Putri Dahlia";
    $mood = "Romantic dream";

    // SONG INTRO
    $sound = 17;
    $pause = '2';
    $intro = $sound + $pause;

    $sound2 = '3';
    $pause2 = 14;
    $out = $sound2 + $pause2;
    
    // LIST OF NOUNS, VERBS, AND ADJECTIVES
    $nouns = ["stars", "dress", "night", "morning", "hand", "love", "feelings", "way", "moonlight", "kiss", "moment", "here", "fear", "deja vu", "dreams", "moon", "one", "life"];
    $verbs = ["here", "disappear", "outshine ", "wear", "dancing", "spend", "reach", "hold", "show", "smiling", "laughing", "dancing", "treasure", "feel", "made", "stay", "let", "realize", "keep", "talking", "live", "drinking", "sacrifice", "last"];
    $adj = ["stunning", "close", "old"];

    // OLD LOVE LYRICS
    $ver1 = ["When you were $verbs[0], the $nouns[0] $verbs[1].", "Nothing can $verbs[2] the $nouns[1] that you $verbs[3].",
                "We should be $verbs[4] 'cause girl you look $adj[0].", "Let's $verbs[5] the $nouns[2] together 'til reach the $nouns[3]"];

    $precho1 = ["Up and above, never enough.", "I wanna $verbs[8] your hand and show what is love.",
                "When you are smiling and when you are laughing.", "We should keep dancing to treasure the feelings"];

    $chorus = ["Like it's the old love (it's the old love).", "This is the way that we both wanna feel.",
                "Under the moonlight we made our first kiss.", "'Cause this is the moment that you made me feel",
                "Like it's the old love (it's the old love).", "Come on and hold me, I want you right here.",
                "Stay close to me, so you don't feel the fear.", "I'll never let go 'cause I'm just right here."];

    $ver2 = ["When I'm with you, it's like déjà vu.", "I realize that dreams really come true.", "We keep on talking for the moment we live in.",
                "Let's keep drinking 'til the moon disappear."];

    $precho2 = ["You are the one, the one that I want.", "The one that will stay by my side 'til I'm gone.",
                "The love of my life and I'll sacrifice.", "Just for the moment we last long forever."];

    $outro = ["Like it's the old love (it's the love).", "This is the way that we both wanna feel.",
                "Under the moonlight we made our first kiss.", "'Cause this is the moment that you made me feel.",
                "Like it's the old love..."];
    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OLD LOVE</title>

    <style>
        body {
                background-color:rgb(180, 163, 137); 
                text-align: center;
                font-family: "Lucida Console", "Lucida Console", monospace;
            }
        h1 {
            font-size: 50px;
        }
    </style>
</head>
<body>
    <h1><?php echo $title; ?></h1>
    <h3>By: <?php echo $artist; ?></h3>
    <h5>Song mood: <?php echo $mood; ?></h5>
    <h5>Song Intro: <?php echo $intro; ?> seconds instrumental</h5> <!--19 seconds instrumental before beat drop, use of type juggling-->
    
    <h1></h1>
    <h3>Verse 1</h3>
    <p><?php echo $ver1[0]; ?></p>
    <p><?php echo $ver1[1]; ?></p>
    <p><?php echo $ver1[2]; ?></p>
    <p><?php echo $ver1[3]; ?></p>

    <h3>Pre-Chorus 1</h3>
    <p><?php echo $precho1[0]; ?></p>
    <p><?php echo $precho1[1]; ?></p>
    <p><?php echo $precho1[2]; ?></p>
    <p><?php echo $precho1[3]; ?></p>

    <h3>Chorus</h3>
    <p><?php echo $chorus[0]; ?></p>
    <p><?php echo $chorus[1]; ?></p>
    <p><?php echo $chorus[2]; ?></p>
    <p><?php echo $chorus[3]; ?></p>
    <p><?php echo $chorus[4]; ?></p>
    <p><?php echo $chorus[5]; ?></p>
    <p><?php echo $chorus[6]; ?></p>
    <p><?php echo $chorus[7]; ?></p>

    <h3>Verse 2</h3>
    <p><?php echo $ver2[0]; ?></p>
    <p><?php echo $ver2[1]; ?></p>
    <p><?php echo $ver2[2]; ?></p>
    <p><?php echo $ver2[3]; ?></p>
        
    <h3>Pre-Chorus 2</h3>
    <p><?php echo $precho2[0]; ?></p>
    <p><?php echo $precho2[1]; ?></p>
    <p><?php echo $precho2[2]; ?></p>
    <p><?php echo $precho2[3]; ?></p>
        
    <h3>Chorus</h3>
    <p><?php echo $chorus[0]; ?></p>
    <p><?php echo $chorus[1]; ?></p>
    <p><?php echo $chorus[2]; ?></p>
    <p><?php echo $chorus[3]; ?></p>
    <p><?php echo $chorus[4]; ?></p>
    <p><?php echo $chorus[5]; ?></p>
    <p><?php echo $chorus[6]; ?></p>
    <p><?php echo $chorus[7]; ?></p>
        
    <h3>Outro</h3>
    <p><?php echo $outro[0]; ?></p>
    <p><?php echo $outro[1]; ?></p>
    <p><?php echo $outro[2]; ?></p>
    <p><?php echo $outro[3]; ?></p>
    <p><?php echo $outro[4]; ?></p>

    <h5>Song Outro: <?php echo $out; ?> seconds instrumental</h5> <!--17 seconds instrumental after beat drop, use of type juggling-->
    <h1></h1>
    <footer>Sison, Franchesca Zyreen | WD201</footer>
</body>
</html>