<?php require_once('Connections/book.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 7.4) {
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

$maxRows_book = 10;
$pageNum_book = 0;
if (isset($_GET['pageNum_book'])) {
  $pageNum_book = $_GET['pageNum_book'];
}
$startRow_book = $pageNum_book * $maxRows_book;

mysql_select_db($database_book, $book);
$query_book = "SELECT * FROM book ORDER BY id DESC";
$query_limit_book = sprintf("%s LIMIT %d, %d", $query_book, $startRow_book, $maxRows_book);
$book = mysql_query($query_limit_book, $book) or die(mysql_error());
$row_book = mysql_fetch_assoc($book);

if (isset($_GET['totalRows_book'])) {
  $totalRows_book = $_GET['totalRows_book'];
} else {
  $all_book = mysql_query($query_book);
  $totalRows_book = mysql_num_rows($all_book);
}
$totalPages_book = ceil($totalRows_book/$maxRows_book)-1;
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NQL6NPVR');</script>
<!-- End Google Tag Manager -->

 <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2P9ECKRLGT"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2P9ECKRLGT');
</script>
<base href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Borders Literature Online | Promoting the Reading of African Books</title>
<meta name="description" content="Borders Literature Online for African books, literature, writings, reviews, interviews, podcasts. Promoting the reading of African books worldwide." /> 

<link href="imaging/favicon.ico" rel="shortcut icon" /> 
<link href="Scripting/normalize.css" rel="stylesheet" type="text/css" media="all" />
<link href="Scripting/getdevice.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" href="Scripting/flexslider.css" type="text/css" media="all" />
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">

<!--images css -->
<!--<link rel="stylesheet" href="borders-new/style2.css">-->

<script type="text/javascript" src="Scripting/jquery-1.3.2.js"></script>
<script defer src="Scripting/jquery.flexslider.js"></script>

 <script type="text/javascript">
    $(function(){
	
    $('.flexslider').flexslider({
    animation: "slide",
    animationLoop: true,
	slideshow: true,
	directionNav: true,
    itemWidth: 270
  });
    });
  </script>
<meta name='ir-site-verification-token' value='1020013520'>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NQL6NPVR"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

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
    <li><a href="Children">SDG Reading lists 6 - 12 Years+</a></li>
    <li><a href="#">Young Adults</a></li>
    <li><a href="announcement">announcements & calls</a></li>
    
    </ul>
	</li>
		<li id="dropdown"><a href="javascript:;">UN SDG Book Club African Chapter</a>
    <ul id="drop-nav">
    <li><a href="Africa_Chapter_Children">SDG Reading lists 6 - 12 Years+</a></li>
      <li><a href="ambassador_schools">UN SDG Student activities</a></li>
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
  <div id="flashdiv"></div>
 

  <marquee style="background-color:#fff"><p> <c style="color:#4da6cb">BORDERS</c> is a joint-organizer of the UNITED NATIONS SDG Book Club. The UN SDG Book Club will be inaugurated on World Book & Copyright Day, 23rd April 2021 with the unveiling of the first sets of books in: Kiswahili, English, Arabic and French, on the dedicated website.Every two months, an honorary book in an indigenous African language will also be showcased alongside the books in the 4 main languages of the African SDG Book Club.</p></marquee>
  
    <div style="background-color:#FFF;">
        <div class="row" style="margin-right: 0;">
            <div class="col-md-9" style="padding-right: 0;">
                <div id="services">
      
    <div class="flexslider">
      <ul class="slides">
       <?php do { ?>
        <li>
            <div class="services">
             <div id="book"><a href="<?php if($row_book['details'] !=''){ echo "books/".$row_book['url']; }else{ echo "Book_Reviews_and_Podcasts/".$row_book['url']; }?>"><img name="" src="uploads/<?php echo $row_book['img']; ?>" width="156" height="233" alt="african books" /></a></div>
              <a href="<?php if($row_book['details'] !=''){ echo "books/".$row_book['url']; }else{ echo "Book_Reviews_and_Podcasts/".$row_book['url']; }?>" class="jaiye">Read more</a>
            </div>
          </li>
          <?php } while ($row_book = mysql_fetch_assoc($book)); ?>
        </ul>

        <div class="clr"></div>
    </div>
                
             </div>
    <div id="content">
  <div id="stand"><span>Welcome to <br />
    <c style="color:#4da6cb">BORDERS</c> 
    <br />
    Literature for all Nations</span>
  <img name="" src="imaging/bannerabout.jpg" width="550" height="350" alt="African Borders" />
  </div>
  <div id="text">
  <span><b><font color="sky blue">BORDERS</b></font> is an exciting voluntary project conceived to promote the reading culture in Nigeria and Africa and to promote the reading of African books worldwide.<br /><br />
In 2015, Borders was a forum for engaging with important issues and events in Africa’s history as recorded or reflected in good books written by Africans and non-Africans.<br/><br/>
In 2016, Borders, additionally, became a platform for introducing to the general public, and in particular to a 15 – 35 year age cohort, literary successors to 1st and 2nd generation African authors.<br/><br/>
In 2017, Borders brought readers insight into the book industry via <a href="Book_Trade_Interviews">book trade interviews</a> with distinguished practitioners: publishers, booksellers, librarians and other stakeholders whose support as consumers and producers of the African book, is vital to the industry.<br/><br/>
In 2017, Borders extended its literary vision around the globe in search of good books to review and authors to interview who have a passion to talk about their work and to share their stories and views with the world. Africanist and Global Interviews provide a home for this broad engagement.
    <br/><br/>
    In 2021, Borders joined the African Chapter of the United Nations Sustainable Development Goals Book Club as a founding partner alongside 5 other pan- African book industry institutions: African Publishers Network (APNET); Association for the Development of Education in Africa (ADEA); African Library & Information Associations and Institutions (AfLIA); Pan-African    Booksellers Association (PABA); Pan-African Writers Association (PAWA). <a href="https://namibia.un.org/en/125415-sdg-book-club-african-chapter" target="_blank">United Nations, Namibia,</a> is the founding technical partner.  UN SDG Book Club Africa targets readers age 6 - 12 years + and their educators.
    <br/><br/>
    In 2026, the multi-volume print and digital <i>anthology</i> entitled Living Sustainably Here: African Perspectives on the SDGs became the new, traditionally published home of the articles in the African Perspectives Series found in the SDG Book Club Africa Articles section of <a href="https://bordersliteratureonline.net/sdg_book_club_africa_articles"> www.bordersliteratureonline.net.</a> <br/>

Living Sustainably Here: African Perspectives on the SDGs was launched on Wednesday, 13 May 2026, at the Nigeria International Book Fair.<br/>

Visit: <a href = "https://livingsustainablyhereanthology.com">www.livingsustainablyhereanthology.com</a>

</span><br/><br/>


  </div>
  <div class="clr"></div>
</div>


<div id="border">
    <!--Removing Services Section -->
    <!--

    <h3 class="fonty">Borders Services</h3>
    <h3 class="text">Some of these services are offered in association with Write-Up Communications in the UK</h3>
        <div class="portfolios">
            <div class="portimg">
            <img name="" src="imaging/tour.png" width="350" height="300" alt="African Book Reviews and Podcasts" />
         <a href="Book_Reviews_and_Podcasts" class="expand">View More</a>
            </div>
          <a href="Book_Reviews_and_Podcasts" class="normlink">Book Reviews <br />(Promotional)</a>
        </div>
        
        
        <div class="portfolios">
          <div class="portimg">
          <img name="" src="imaging/copy.png" width="350" height="300" alt="African write" />
         <a href="http://www.write-upcommunications.co.uk" target="_blank" class="expand">View More</a>
          </div>
          <a href="http://www.write-upcommunications.co.uk" target="_blank"  class="normlink">Copywriting, Proofreading & Copy editing </a>
        </div> 
        
        
        <div class="portfolios">
          <div class="portimg">
          <img name="" src="imaging/interview.png" width="350" height="300" alt="Copywriting, Proofreading & Copy editing" />
         <a href="Book_Trade_Interviews" class="expand">View More</a>
          </div>
          <a href="Book_Trade_Interviews" class="normlink">Author Interviews <br />(Promotional)</a>
        </div>
        
        <div class="portfolios">
          <div class="portimg">
          <img name="" src="imaging/promotion.png" width="350" height="300" alt="Author Interviews " />
         <a href="gallery" class="expand">View More</a>
          </div>
          <a href="gallery" class="normlink">Literature Appreciation<br /> Workshops</a>
        </div>
      
            
                
        <div class="portfolios">
          <div class="portimg">
          <img name="" src="uploads/IPA Attendee 4.png" width="350" height="300" alt=">Literature Appreciation  Workshops"/>
         <a href="Events" target="_blank" class="expand">View More</a>
          </div>
          <a href="Events" target="_blank" class="normlink">Publishing & Literary Event Reviews</a>
        </div>
        
    -->    
    <!-- Services section  removed-->          
        
    <div class="clr"></div>
</div>
</div>


<div class="col-md-3" style="padding-right: 0;">
  <?php include("sidebar.php"); ?>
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
      </div>
      <div class="clr"></div>
      </div>
    <div id="footext"><span>Copyright © Olatoun Williams | National Copyright Commission Number: LW0620</span></div>
  </div>
</div>
<script type="text/javascript" src="//downloads.mailchimp.com/js/signup-forms/popup/embed.js" data-dojo-config="usePlainJson: true, isDebug: false"></script>
<script type="text/javascript">require(["mojo/signup-forms/Loader"], function(L) { L.start({"baseUrl":"mc.us17.list-manage.com","uuid":"cac56622774697b1fab193719","lid":"3a4dae69e0"}) })</script>

<script src="borders-new/script.js"></script>
</body>
</html>
<?php
mysql_free_result($book);
?>