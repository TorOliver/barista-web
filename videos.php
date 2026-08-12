<!DOCTYPE HTML>
<html>
<?php
include "head.php";
?>

<link href="lightbox/css/lightbox.css" rel="stylesheet" />
<script src="lightbox/js/lightbox.js"></script>

</head>

<body>

	<div id="wrapper">
	
    <?php include "header.php"; ?>
    <?php include "navigation.php"; ?>
		
		<section id="content" class="inner">
			
            <?php include "right_column.php"; ?>				
			
			<article>
				<section id="videos">
                <h1>VIDEOS</h1>
                <?php
                $qry = mysql_query("SELECT * FROM h_videos") or die(mysql_error());
                while ($row = mysql_fetch_array($qry)) {
                    $id = $row['id'];
                    $video_id = $row['video_id'];
                    
                    // Fetch video metadata via YouTube oEmbed API
                    $json_url = "https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v=" . urlencode($video_id) . "&format=json";

                    $opts = [
                        "http" => [
                            "method" => "GET",
                            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
                        ],
                        "ssl" => [
                            "verify_peer" => false,
                            "verify_peer_name" => false
                        ]
                    ];
                    $context = stream_context_create($opts);

                    $json_data = @file_get_contents($json_url, false, $context);

                    if ($json_data !== false) {
                        $video_info = json_decode($json_data, true);
                        $title  = isset($video_info['title']) ? $video_info['title'] : "Vídeo";
                        $author = isset($video_info['author_name']) ? $video_info['author_name'] : "";
                    } else {
                        $title  = "Vídeo";
                        $author = "";
                    }
                ?>
				<div>
					<a class="youtube" href="http://www.youtube.com/embed/<?php echo $video_id ?>?rel=0&amp;wmode=transparent" title="<?php echo htmlspecialchars($title, ENT_QUOTES); ?>">
                        <img src="thumb_makers/thumb_videos.php?file=<?php echo $video_id."/hqdefault.jpg"."&w=180&h=120" ?>" width="180" height="120" alt="" />
                    </a>
                    <h3><?php echo htmlspecialchars($title); ?></h3>
					<p><?php echo htmlspecialchars($author); ?></p>
				</div>
                <?php
                }
                ?>
				</section>
			</article>

			<div class="clear"></div>
		
		</section>
		
    <?php include "footer.php"; ?>
		
	</div>
	
</body>
</html>