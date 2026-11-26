<?php if(!isset($PDO)) include("Connections/book.php"); ?>
<ul class="latest_content_ul" style="margin-right: 1px; margin-left: 1px;">
    <li class="latest_content_li">
      
      <h3 class="latest_content_title" style="margin-top: 0;">Latest Book Reviews:</h3>
      <?php
      $book_reviews = $PDO->query("SELECT * FROM book ORDER BY date DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
      ?>
      <ul style="list-style-type:square; padding: 0 10px 0 10px;">

        <?php foreach ($book_reviews as $book_review) { ?>
        <li>
          <div class="row">
            <div class="col-xs-3">
              <img src="/uploads/<?=$book_review['img']?>" alt="">
            </div>
            <div class="col-xs-9">
              <a style="text-decoration:none" class="book_title_custom" href="/books/<?=$book_review['url']?>"><?=$book_review['name']?></a><br> <?=str_replace('-', " ", $book_review['author'])?>
            </div>

          </div>
          
        </li>
        <?php }?>
		      <?php
      $short_stories = $PDO->query("SELECT * FROM shortstories ORDER BY date DESC LIMIT 1")->fetchAll(PDO::FETCH_ASSOC);
      ?>
	   <?php foreach ($short_stories as $short_storie) { ?>
        <li>
          <div class="row">
            <div class="col-xs-3">
              <img src="/uploads/<?=$short_storie['img']?>" alt="">
            </div>
            <div class="col-xs-9">
              <a style="text-decoration:none" class="book_title_custom" href="/Storiesdetails/<?=$short_storie['url']?>"><?=$short_storie['title']?></a><br> <?=str_replace('-', " ", $short_storie['author'])?>
            </div>

          </div>
          
        </li>
        <?php }?>
      </ul>
      
         <li class="latest_content_li">
      <h3 class="latest_content_title">Latest Feature Celebrating Women:</h3>
      <?php
      $women = $PDO->query("SELECT * FROM CelebratingWomen ORDER BY date DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
      ?>
      <ul style="list-style-type:square; padding: 0 10px 0 10px;">

                <?php foreach ($women as $women) { ?>
        
        <li><a style="text-decoration:none" href="/womendetails/<?=$women['url']?>"><?=$women['title']?></a><br><?=$women['title']?></li>
        <?php }?>



      </ul>
     <!-- <div class="ad_location"><script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
 sidebar 
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-1083975401696351"
     data-ad-slot="5493718966"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
        <!--<a href="javascript:;"><img src="/images/banner.jpg"></a>
      </div>-->
    </li>
    <li class="latest_content_li">
      <h3 class="latest_content_title">Latest Interviews:</h3>
      <?php
            $book_trade = $PDO->query("SELECT * FROM interview ORDER BY date DESC LIMIT 1")->fetchAll(PDO::FETCH_ASSOC);
      $global_interviews = $PDO->query("SELECT * FROM globalinterview ORDER BY date DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
      $african_and_global_interviews = $PDO->query("SELECT * FROM interview2 ORDER BY date DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
      ?>
      <ul style="list-style-type:square; padding: 0 10px 0 10px;">
                   
         <?php foreach ($book_trade as $interviews) { ?>
        <li><a style="text-decoration:none" href="/tradedetail/<?=$interviews['url']?>"><?=$interviews['title']?></a><br>
          <?=substr($interviews['sidetext'], 0, 97);?> ...</li>
        <?php }?>

          <?php foreach ($african_and_global_interviews as $interview) { ?>
        <li><a style="text-decoration:none" href="/globaldetail/<?=$interview['url']?>"><?=$interview['title']?></a><br>
          <?=substr($interview['sidetext'], 0, 97);?> ...</li>
        <?php }?>
        
        <?php foreach ($global_interviews as $interview) { ?>
        <li>
          <a style="text-decoration:none" href="/globaldetails/<?=$interview['url']?>"><?=$interview['title']?></a><br>
          <?=substr($interview['sidetext'], 0, 97);?> ...
        </li>
        <?php }?>

      </ul>
      
    </li>
    <li class="latest_content_li">
      <h3 class="latest_content_title">Events:</h3>
      <?php
      $events = $PDO->query("SELECT * FROM Event ORDER BY date DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
      ?>
      <ul style="list-style-type:square; padding: 0 10px 0 10px;">

        <?php foreach ($events as $event) { ?>
        <li><a style="text-decoration:none" href="/eventdetails/<?=$event['url']?>"><?=$event['name']?></a><br><?=$event['Title']?></li>
        <?php }?>

      </ul>
      <!--<div class="ad_location">
          <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
 sidebar -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-1083975401696351"
     data-ad-slot="5493718966"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
        <!--<a href="javascript:;"><img src="/images/banner.jpg"></a>
      </div>-->
    </li>
  </ul>