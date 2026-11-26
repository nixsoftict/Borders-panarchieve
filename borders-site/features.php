<?php require_once('Connections/book.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

$currentPage = $_SERVER["PHP_SELF"];

$maxRows_check = 15;
$pageNum_check = 0;
if (isset($_GET['pageNum_check'])) {
  $pageNum_check = $_GET['pageNum_check'];
}
$startRow_check = $pageNum_check * $maxRows_check;

mysql_select_db($database_book, $book);
$query_check = "SELECT * FROM features ORDER BY id DESC";
$query_limit_check = sprintf("%s LIMIT %d, %d", $query_check, $startRow_check, $maxRows_check);
$check = mysql_query($query_limit_check, $book) or die(mysql_error());
$row_check = mysql_fetch_assoc($check);

if (isset($_GET['totalRows_check'])) {
  $totalRows_check = $_GET['totalRows_check'];
} else {
  $all_check = mysql_query($query_check);
  $totalRows_check = mysql_num_rows($all_check);
}
$totalPages_check = ceil($totalRows_check/$maxRows_check)-1;

$queryString_check = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_check") == false && 
        stristr($param, "totalRows_check") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_blog = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_check = sprintf("&totalRows_check=%d%s", $totalRows_check, $queryString_check);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({
          google_ad_client: "ca-pub-1083975401696351",
          enable_page_level_ads: true
     });
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2P9ECKRLGT"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2P9ECKRLGT');
</script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width" />
<meta name="description" content="African Books Reviews & Podcast: African and global writing, book reviews, interviews, podcasts,african literature reviews, african books by Olatoun Gabi-Williams" /> 
<title>Features Articles | Borders Literature Online</title>
<link href="imaging/favicon.ico" rel="shortcut icon" />
<base href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/" />
<link href="Scripting/normalize.css" rel="stylesheet" type="text/css" media="all" />
<link href="Scripting/getdevice.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
</head>

<body>
<div id="topdiv" style="background-image: none; background-color: white;">
  <div class="wrapper">
  <a href="index.php"><img name="" src="imaging/newlogo.jpeg" width="300" height="100" alt="Borders Literature Online" /></a>
  </div>
</div>
<div id="nav">
  <div class="wrapper">
    <div id="navbar">
  <ul>
     <li style="margin-left:0px;"><a href="/">Home</a></li>
    <li><a href="about">About Us</a></li>
    <li><a href="Book_Reviews_and_Podcasts">Book Reviews & Podcast</a></li>
    <li><a href="Global_Reviews">Global Reviews</a></li>
    
     <li id="dropdown"><a href="javascript:;">Interviews & Short Story Reviews</a>
  <ul id="drop-nav">
    <li><a href="Book_Trade_Interviews">Book Trade Interviews</a></li>
    <br><li><a href="Short_Story_Reviews">Short Story Reviews</a></li>
    </ul>
  </li>
  
    <li id="flyout"><a href="javascript:;">Africanist & Global</a>
    <ul id="flyout-nav">
    <li><a href="Global_Interviews">Global Interviews</a></li>
    <br><li><a href="Africanist_and_Global">Africanist & Global</a></li>
    <br><li><a href="celebrating_Women">Celebrating Women</a></li>
    </ul>
  </li>
  <li id="dropdown"><a href="javascript:;">BORDERS SDG Book Club</a>
    <ul id="drop-nav">
    <li><a href="Children">Children 6 - 12 Years</a></li>
    <li><a href="#">Young Adults</a></li>
    <li><a href="announcement">announcements & calls</a></li>
    
    </ul>
  </li>
      <li id="dropdown"><a href="javascript:;">UN SDG Book Club African Chapter</a>
    <ul id="drop-nav">
    <li><a href="Africa_Chapter_Children">Children 6 - 12 Years</a></li>
    <li><a href="ambassador_schools">Ambassador Schools SDG Book Club Ideas Sheets</a></li>
       <li><a href="africa_chapter_announcement">announcements</a></li>
                <li><a href="SDG_Africa_Interviews">SDG Book Club Africa Interviews</a></li>
    <li><a href="world_day_projects">World Days Projects</a></li>
    <li><a href="sdg_book_club_africa_articles">SDG Book Club Africa Articles</a></li>
        <li><a href="sdg-book-club-africa-studio">Sdg Book Club Africa Studio</a></li>
        <li><a href="bookfair_festival">Book Fairs & Festival</a></li>
    <li><a href="the_17_stories_project">The 17 Stories Project NVN</a></li>
        
    </ul>
  </li>
          <li id="dropdown"><a href="javascript:;">Articles</a>
    <ul id="drop-nav">
    <li><a href="features">Feature Articles</a></li>
    <li><a href="christian">Christian Articles</a></li>
        <li><a href="health">Health Articles</a></li>
    </ul>
  </li>
          <li id="dropdown"><a href="javascript:;">Pan-Africa Archives</a>
    <ul id="drop-nav">
    <li><a href="pan_africa_olatoun.php">Olatoun Gabi-Williams</a></li>
    <li><a href="pan_africa_lola.php">Lola Bailey</a></li>
    <li><a href="pan_africa_dami.php">Dami Williams-Shires</a></li>
    </ul>
  </li>
 <li> <a href="workshops.php"> Workshops & Seminars</a></li>
  
    <li><a href="Events">Events</a></li>
        <li><a href="video">Videos</a></li>
<li><a href="Comment_About_Borders_Africa_Documents">Borders In The News/Africa Docs</a></li>
    <li><a href="contact">Contact Us</a></li>
    <li><a href="links">Links</a></li>
    <li><a href="faq">Faq</a></li>
  </ul>
  <div class="clr"></div>
    </div>
  </div>
</div>
<br>
<div class="wrapper">
<div class="white_div">
  <div class="row" style="margin-right: 0;">
    <div class="col-md-9" style="padding-right: 0;">
  <div id="scon">
      <h3>Feature Articles</h3>
      <div id="navin">
        <a href="#">Home /</a><span>Features</span>
        </ul>
        <div class="clr"></div>
      </div>
      
        <?php do { ?>
          <div class="filter">
            <div id="tola">
              <div class="date"><span style="font-weight:bold; display:block; padding-left:12%;"><?php $edate = strtotime($row_check['date']);
            echo date("F d, Y", $edate); ?></span></div>
              <div class="book"><a href="books/<?php echo $row_check['url']; ?>"><img name="" src="uploads/<?php echo $row_check['img']; ?>" alt="" /></a></div>
              
              <div class="clr"></div>
            </div>
            <div id="tosin">
              <div><a href="authors/<?php echo $row_check['author']; ?>"><?php echo $row_check['name']; ?></a></div>
              <span><?php echo $row_check['title']; ?></span>
              <h4><?php echo $row_check['publisher']; ?></h4>
              <?php if($row_check['paudio'] !=''){ ?>
              <a href="podcasts/<?php echo $row_check['url']; ?>" style="margin-right:20px">Podcast</a>
              <?php }if($row_check['details'] !=''){ ?>
              <a href="features_details/<?php echo $row_check['url']; ?>">Article</a>
              <?php } ?>
              <div class="clr"></div>
            </div>
            <div class="clr"></div>
          </div>
          <?php } while ($row_check = mysql_fetch_assoc($check)); ?>
      <div id="pagin">
        <?php if ($pageNum_check > 0) { // Show if not first page ?>
          <a href="<?php printf("%s?pageNum_check=%d%s", $currentPage, 0, $queryString_check); ?>">First</a>
               <?php } // Show if not first page ?>
           <?php if ($pageNum_check > 0) { // Show if not first page ?>
           <a href="<?php printf("%s?pageNum_check=%d%s", $currentPage, max(0, $pageNum_check - 1), $queryString_check); ?>">Previous</a>
           <?php } if ($totalPages_check > 0) {
    for ($counter = 0; $counter < $totalPages_check+1; $counter++) { 
        if($counter == 9){
        break;
      }
      else if($_GET['pageNum_check'] == $counter){ ?>
  <a href="<?php printf("%s?pageNum_check=%d%s", $currentPage, $counter, $queryString_check); ?>" class="active"><?php echo $counter + 1; ?></a>
  <?php }else{  ?>
  <a href="<?php printf("%s?pageNum_check=%d%s", $currentPage, $counter, $queryString_check); ?>"><?php echo $counter + 1; ?></a><?php } } } ?>
           

               
           <?php if ($pageNum_check < $totalPages_check) { // Show if not last page ?>
           <a href="<?php printf("%s?pageNum_check=%d%s", $currentPage, min($totalPages_check, $pageNum_check + 1), $queryString_check); ?>">Next</a>
               <?php } // Show if not last page ?>
           <?php if ($pageNum_check < $totalPages_check) { // Show if not last page ?>
           <a href="<?php printf("%s?pageNum_check=%d%s", $currentPage, $totalPages_check, $queryString_check); ?>">Last</a>
               <?php } // Show if not last page ?>
        <div class="clr"></div>
      </div>
  </div>
  
  
</div>


<div class="col-md-3" style="padding-right: 0;">
  <?php include("sidebar.php"); ?>
</div>

</div>



  </div>
</div>
</div>
<div id="footer">
  <div class="wrapper">
    <div id="foot-opt">
      <div class="escobar">
      <span><strong>Email</strong> : <d>Host@bordersliteratureonline.net</d></span>
      <span><strong> Tel</strong> :  0803 344 7167</span>
      <span><strong>Link Tree</strong>: <a href="https://heylink.me/OlatounGabi-Williams/">OlatounGabi-Williams</a></span>      <div style="margin-left:0px">
<!-- Begin MailChimp Signup Form -->
<link href="//cdn-images.mailchimp.com/embedcode/classic-10_7.css" rel="stylesheet" type="text/css">
<div id="mc_embed_signup" style="margin-left:0px">
<form action="https://bordersliteratureonline.us17.list-manage.com/subscribe/post?u=cac56622774697b1fab193719&amp;id=3a4dae69e0" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank" novalidate>
    <div id="mc_embed_signup_scroll" style="margin:0px">
<div class="mc-field-group" style="margin-bottom:0px">
     <label for="mce-EMAIL" style="font-size:16px; color:#CCC">Subscribe to our mailing list</label>
  <input type="email" value="" name="EMAIL" style="width:90%" class="required email" id="mce-EMAIL">
</div>
   <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
    <div style="position: absolute; left: -5000px;" aria-hidden="true; margin:0px"><input type="text" name="b_cac56622774697b1fab193719_3a4dae69e0" tabindex="-1" value=""></div>
    <div class="clear"><input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="button" style="width:94%"></div>
    </div>
</form>
</div>
<script type='text/javascript' src='//s3.amazonaws.com/downloads.mailchimp.com/js/mc-validate.js'></script><script type='text/javascript'>(function($) {window.fnames = new Array(); window.ftypes = new Array();fnames[0]='EMAIL';ftypes[0]='email';fnames[1]='FNAME';ftypes[1]='text';fnames[2]='LNAME';ftypes[2]='text';fnames[3]='BIRTHDAY';ftypes[3]='birthday';}(jQuery));var $mcj = jQuery.noConflict(true);</script>
<!--End mc_embed_signup-->
      </div>
      </div>
      
       <div class="shyne">
      <h3 style="text-align:center;">Services</h3>
      <div>
           <!-- removing proofreading & Copy editing services-->
          <!--
          <a href="http://www.write-upcommunications.co.uk" target="_blank">Proofreading & Copy editing</a> -->
          
        <a href="Book_Trade_Interviews">Author Interviews</a><a href="gallery">Literature Appreciation Workshops</a>
       </div>
       
      <div> <a href="Book_Reviews_and_Podcasts">Book Reviews</a>
        
        <!-- removing copywriting services-->
        <!--
        <a href="http://www.write-upcommunications.co.uk" target="_blank">Copywriting</a> -->
        
        </div>
        
      <div class="clr"></div>
      </div>
      <div class="escobar" id="last">
      <h3>Connect With Us</h3>
   <span> We're on Social Networks. Follow us & get in touch.</span>
   
   <div class="">
       <a class="sprite facebook-icon" href="https://www.facebook.com/bordersliteratureonline/" target="_blank" title="Join us on Facebook"> </a>
   
   <a class="sprite twitter-icon" href="https://twitter.com/bordersliterat1" target="_blank" title="Follow us on twitter"></a>
   <a class="sprite academia-icon" href="https://bristol.academia.edu/OlatounWilliams" target="_blank" title="Read more on academia"></a></div>
  
   </div>
      <div class="clr"></div>
      </div>
    <div id="footext"><span>Copyright © Olatoun Gabi-Williams | National Copyright Commission Number: LW0620</span></div>
</div>
</body>
</html>
<?php
mysql_free_result($check);

?>