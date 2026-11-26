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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "comming")) {
	if($_POST['coding'] == 19){
  $insertSQL = sprintf("INSERT INTO africachapterchildrencomment (bid, commentin, fname, mail) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['interview_id'], "int"),
                       GetSQLValueString($_POST['comments'], "text"),
                       GetSQLValueString($_POST['fname'], "text"),
                       GetSQLValueString($_POST['mail'], "text"));
//echo '<pre>'; print_r($insertSQL); die;
  mysql_select_db($database_book, $book);
  $Result1 = mysql_query($insertSQL, $book) or die(mysql_error());
$url=$_SERVER['HTTP_ORIGIN'].$_SERVER['REQUEST_URI'];
  $insertGoTo = "the_17_stories_project_detail/".$_POST['url'];
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
 // header(sprintf("Location: %s", $insertGoTo));
   header(sprintf("Location: %s", $url));
	}else{
		
		$insertGoTo = "the_17_stories_project_detail/".$_POST['url']."/error";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
	}
}


$colname_traders = "-1";
if (isset($_GET['q'])) {
  $colname_traders = $_GET['q'];
}
mysql_select_db($database_book, $book);
$query_traders = sprintf("SELECT * FROM storiesproject WHERE url = %s", GetSQLValueString($colname_traders, "text"));
$traders = mysql_query($query_traders, $book) or die(mysql_error());
$row_traders = mysql_fetch_assoc($traders);
$row_authordetails = mysql_fetch_assoc($traders);
$totalRows_traders = mysql_num_rows($traders);






//echo '<pre>'; print_r($row_authordetails); die;
$colname_commenting = "-1";
if (isset($row_traders['id'])) {
  $colname_commenting = $row_traders['id'];
}
mysql_select_db($database_book, $book);
$query_commenting = sprintf("SELECT * FROM storiesprojectcomment WHERE bid = %s ORDER BY id DESC", GetSQLValueString($colname_commenting, "int"));
$commenting = mysql_query($query_commenting, $book) or die(mysql_error());
$row_commenting = mysql_fetch_assoc($commenting);
$totalRows_commenting = mysql_num_rows($commenting);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta charset="utf-8">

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

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
<meta name="description" content="The 17 Stories Project NVN ( <?php echo $row_traders['title']; ?>)" /> 
<title>Borders Literature Online | The 17 Stories Project NVN ( <?php echo $row_traders['title']; ?>) </title> 
<link href="imaging/favicon.ico" rel="shortcut icon" />
<base href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/" />
<link href="Scripting/normalize.css" rel="stylesheet" type="text/css" media="all" />
<link href="Scripting/getdevice.css" rel="stylesheet" type="text/css" media="all" />
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationTextarea.css" rel="stylesheet" type="text/css" />
<link href="jQuery/css/style.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationTextarea.js" type="text/javascript"></script>
<script type="text/javascript">var switchTo5x=true;</script>
<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=60e808e9baf861001984cbad&product=sop' async='async'></script>
<script type="text/javascript">stLight.options({publisher: "09a46005-f45b-400f-9230-7a1c97d221c2", doNotHash: false, doNotCopy: false, hashAddressBar: false});</script>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<style>
#commentss {
	padding-top: 20px;
	border-top-width: 1px;
	border-top-style: solid;
	border-top-color: #CCC;
	margin-bottom: 30px;
}
#dcomment {
	margin-bottom: 15px;
	border-bottom-width: 1px;
	border-bottom-style: dotted;
	border-bottom-color: #CCC;
}
#dcomment span {
	display: block;
	margin-bottom: 5px;
	font-weight: bold;
}
#tit{
	line-height:24px;
}
#scon img{
  max-width: 100%;
}
</style>
</head>

<body >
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
      <h3><?php echo $row_traders['title']; ?></h3>
      <div id="navin">
        <a href="#">Home /</a><a href="#">The 17 Stories Project NVN /</a><span><?php echo $row_traders['title']; ?></span>
        <div class="clr"></div>
      </div>
      <!--div style="padding:8px; background-color:#D9D9D9; margin-bottom:30px"><strong>Share:</strong> 
                <span class='st_facebook' displayText='Facebook'></span>
                <span class='st_twitter' displayText='Tweet'></span>
		<span class='st_linkedin' displayText='LinkedIn'></span>
		<span class='st_googleplus' displayText='Google +'></span>
		<span class='st_instagram' displayText='Instagram'></span>
		<span class='st_email' displayText='Email'></span></div-->
		      <div style="padding:8px; background-color:#D9D9D9; margin-bottom:30px"><strong>Share:</strong> 
                <span><div class="sharethis-inline-share-buttons"></div> </span>
</div>
<div class="filter">
                  <div id="tola">
            
              <div id="book" style="margin-left:5%;"><img name="" src="uploads/<?php echo $row_traders['img']; ?>" width="286px" height="357px" alt="<?php echo $row_check['title']; ?>" /></a></div>
              <!--button style="display:block; background-color:#0066ff; font-weight:normal;font-size:16px; margin:10px 0px 0px 10px;" ><a  style="color:#ffffff;" href="<?php echo $row_traders['aff_link']; ?>" >Click Here To Buy</a></button-->
              <div class="clr"></div>
            </div>
            <div id="tosin2" style="margin-top:0px;">
		            <h2 style="display:block; font-size:20px; text-decoration:underline; line-height:30px; font-weight:normal; margin-bottom:10px; color:#000; margin-bottom:7px; width:100%; background-color:#FFF; padding:0px; text-align:left"><?php echo $row_traders['title']; ?></h2>
              			<h4 style="line-height:10px; font-size:20px;"><strong>Author:</strong><?php echo $row_traders['author']; ?></h4>


<?php if($row_traders['illustrator'] !=''){ ?><h4 style="line-height:10px; font-size:20px;"><strong>Illustrator:</strong><?php echo $row_traders['illustrator']; ?></h4>
<?php } ?>
				<h4 style="line-height:10px; font-size:20px;"><strong>Age: </strong><?php echo $row_traders['age']; ?></h4>
			<h4 style="line-height:10px; font-size:20px;"><strong>Country: </strong><?php echo $row_traders['country']; ?></h4>
            <h4 style="line-height:10px; font-size:20px;"><strong>School: </strong><?php echo $row_traders['school']; ?></h4>
			


				
				              			<?php if($row_traders['isbn10'] !=''){ ?><h4 style="line-height:10px; font-size:20px;"><strong>ISBN10:</strong><?php echo $row_traders['isbn10']; ?></h4>
<?php } ?>
				              			<?php if($row_traders['isbn13'] !=''){ ?><h4 style="line-height:10px; font-size:20px;"><strong>ISBN13:</strong><?php echo $row_traders['isbn13']; ?></h4>
<?php } ?>
				              			<?php if($row_traders['isbn'] !=''){ ?><h4 style="line-height:10px; font-size:20px;"><strong>ISBN:</strong><?php echo $row_traders['isbn']; ?></h4>
<?php } ?>
			</div>
			<div class="clr"></div>
			  <div style="display:block; font-weight:normal; font-size:18px; text-align:justify; padding-bottom:15px; padding-top:0px;"><?php echo $row_traders['details']; ?>
                   	
			</div>
			
            <div class="clr"></div>
    <!--marquee style="background-color:#fff"><p>To learn more about activities which promote the child's right to participate,visit: <a style="text-decoration:none" href="https://www.academia.edu/35030814/Implementing_The_Participation_Rights_Of_Children_In_Institutions"> Implementing The Participation Rights Of Children In Institutions.</a> </p></marquee-->
	  </div>
	  
<div style="margin-top:20px; border-top:solid 1px #CCC; padding-top:2px">
      <div id="commentss">
      <span class="sfont"><?php echo $totalRows_commenting; ?> Comment(s) </span>
      <div class="uling">
        <?php 
		if($totalRows_commenting == 0){
			
			echo "No Comments";
		}else{
		
		do { ?>
          <div id="dcomment">
            <span>Posted by <?php echo $row_commenting['fname']; ?> | <?php $ddate = strtotime($row_commenting['adate']);
						echo date("d.F.Y G:i:s", $ddate); ?></span>
            <?php echo $row_commenting['commentin']; ?>
            
          </div>
          <?php } while ($row_commenting = mysql_fetch_assoc($commenting));  } ?>
      </div>
      </div>
      <div id="addcomment">
      <h3 class="font1">Add A Comment</h3>
      <div>
      <form id="comming" name="comming" method="POST" action="<?php echo $editFormAction; ?>">
	  <input type='hidden' name="interview_id" value="<?php echo $row_traders['id'];?>"/>
      <table width="100%" cellpadding="10" cellspacing="0">
      <tr>
    <td colspan="2" align="center" style="color:#900"><?php if(isset($_GET['err'])){ echo "Please Fill in all fields and make sure the secret code is correct";  } ?></td>
    </tr>
  <tr>
    <td width="36%"><strong>Preferred Display Name:</strong></td>
    <td width="64%">
      <span id="sprytextfield1">
        <input name="fname" type="text" class="txt" id="fname" />
        <span class="textfieldRequiredMsg">*</span></span>
    </td>
  </tr>
  <tr>
    <td><strong>Email Address:</strong></td>
    <td><span id="sprytextfield2">
    <label for="mail"></label>
    <input name="mail" type="text" class="txt" id="mail" />
    <span class="textfieldRequiredMsg">*</span><span class="textfieldInvalidFormatMsg">Invalid email.</span></span></td>
  </tr>
  <tr>
    <td valign="top"><strong>Your Comment:</strong></td>
    <td><span id="sprytextarea1">
      <label for="comments"></label>
      <textarea name="comments" cols="45" rows="5" class="txt" id="comments"></textarea>
      <span class="textareaRequiredMsg">*</span></span></td>
  </tr>
  <tr>
    <td valign="top">Please add up this figures.</td>
    <td><img name="" src="imaging/barcode.jpg" width="150" height="40" alt="" /><br />
<span id="sprytextfield3">
      <label for="coding"></label>
      <input type="text" name="coding" id="coding" />
      <span class="textfieldRequiredMsg">*</span></span></td>
  </tr>
  <tr>
    <td><input name="bid" type="hidden" value="<?php echo $row_author2details['id']; ?>" />
      <input type="hidden" name="urls" id="$commenting" value="<?php echo $row_author2details['urls']; ?>" />
   <input name="button" type="submit" class="btn" id="button" value="Submit" /></td>
  </tr>
</table>
      <input type="hidden" name="MM_insert" value="comming" />
      </form>
</div>
      </div>
      </div>
    </div>

    </div>
        <amp-auto-ads type="adsense"
              data-ad-client="ca-pub-1083975401696351">
    </amp-auto-ads>
  <div class="col-md-3" style="padding-right: 0;">
    <?php include("sidebar.php"); ?>
  </div>
  </div>

  </div>
   <div id="flashdivr"></div>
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
    <div id="footext"><span>Copyright © Olatoun Williams | National Copyright Commission Number: LW0620</span></div>
  </div>
</div>
</body>
</html>
<?php
mysql_free_result($traders);
?>