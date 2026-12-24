<?php

//This include defines the relative path to the root directory from this sub-directory
include_once("root.inc.php");

//include web site settings
include_once($ROOT . "/includes/WebsiteSettings.php");

//include Thurdy settings
include_once(SETTINGS_DIR . "/ThurdySettings.php");

//include common functions
include_once(INCLUDE_DIR . "/commonFunctions.php");

include_once(DATALAYER_DIR . "/Review.php");
include_once(DATALAYER_DIR . "/ReviewRepository.php");

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<?php
$sPageTitle = "READ";
$sPageDescription = "Slightly funny, occassionally dystopian, always weird";
$sPageName = "Oddities";
$sPageLogo = "logo-read.png";
$fb_image = "FB_oddities.png";

include_once(INCLUDE_DIR . "/Head.php");
?>

<body>
    <div class="container">
        <div class="row">
            <?php include_once(INCLUDE_DIR . "/Header.php"); ?>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <main role="main">
                    <div class="row">
                        <div class="col-xs-12 col-sm-4 center-contents">
                            <img class="cdCover" src="<?php echo IMG_DIR; ?>/oddities-cover.gif">
                        </div>
                        <div class="col-xs-12 col-sm-8">
                            <?php
                            $odditiesReviews = (new \Datalayer\ReviewRepository())->find([
                                'productId' => ODDITIES_PRODUCT_ID,
                            ]);
                            foreach ($odditiesReviews as $oReview) {
                                echo '<blockquote class="review">';
                                echo '<p>' . $oReview->excerpt . '</p>';
                                echo '<cite>';
                                echo $oReview->author;
                                if (!empty($oReview->source)) {
                                    echo ' (';
                                    if (!empty($oReview->url)) {
                                        echo '<a href="' . $oReview->url . '" target="_blank">' . $oReview->source . '</a>';
                                    } else {
                                        echo $oReview->source;
                                    }
                                    echo ')';
                                }
                                echo '</cite>';
                                echo '</blockquote>';
                            }
                            ?>
                            <div class="blurb">
                                <p>A dystopian vampire teenager, severed finger salad topping, disgruntled Teddy bears,
                                    and an army of Percivals.
                                    What do these all have in common? They are all trapped within the pages of this
                                    collection of stories,
                                    like a genie waiting to be released from a bottle. Oh, forgot to say, there's a
                                    genie in there too, but not one
                                    like you're picturing. This one is actually ... well, you'll find out.</p>
                                <p>So, for those of you who spend your life in a state of perpetual distraction,
                                    who want to buy everything in the art supply shop, whose co-workers don't know you
                                    write poetry...</p>
                                <p>no more staring into the mirror wondering how nice it would be to have horns.</p>
                                <p>It's time to grow a pair.</p>

                            </div>
                            <div class="center-contents">
                                <a href="https://www.amazon.com/s?k=thurdy+oddities&crid=38I85PNWYS4F4&sprefix=thurdy+oddities%2Caps%2C126&ref=nb_sb_noss_2"
                                    target="_blank">
                                    <div class="button purchase-button">PURCHASE</div>
                                </a>
                            </div>
                        </div>
                        <div class="col-xs-12" style="margin: 15px 0;">
                            <div class="center-contents">
                                <h1>INFO</h1>
                            </div>
                        </div>
                        <div class="col-xs-12 col-md-3">
                            <div class="center-contents">
                                <h3>PRESS RELEASE</h3>
                                <a href="<?php echo PDF_DIR ?>/OdditiesPR.pdf" target="_blank">
                                    <img src="<?php echo IMG_DIR ?>/pdf_icon.png" style="width: 200px;">
                                </a>
                            </div>
                        </div>
                        <div class="col-xs-12 col-md-3">

                            <div class="book-info">
                                <p>
                                    <b>ISBNs</b>
                                <ul>
                                    <li>979-8-218-34201-2 (paperback)</li>
                                    <li>979-8-9898121-0-3 (eBook)</li>
                                    <li>979-8-9898121-1-0 (hardcover)</li>
                                </ul>
                                </p>
                            </div>
                        </div>
                        <div class="col-xs-12 col-md-3">
                            <div class="book-info">
                                <p>
                                    <b>ASINs</b>
                                <ul>
                                    <li>B0CSHF89KK (paperback)</li>
                                    <li>B0CSF6C6FW (eBook)</li>
                                    <li>B0CSM3PXJW (hardcover)</li>
                                </ul>
                                </p>
                            </div>
                        </div>
                        <div class="col-xs-12 col-md-3">
                            <div class="center-contents" style="padding: 15px;">
                                <h3><?php renderEmailLink('PRESS & INQUIRIES') ?></h3>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="row">
            <?php
            include_once(INCLUDE_DIR . "/Footer.php");
            ?>
        </div>
    </div>
</body>

</html>