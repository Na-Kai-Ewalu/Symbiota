<?php
include_once('../config/symbini.php');
header("Content-Type: text/html; charset=".$CHARSET);
//if($LANG_TAG == 'en' || !file_exists($SERVER_ROOT.'/content/lang/misc/aboutproject.' . $LANG_TAG . '.php'))
//include_once($SERVER_ROOT . '/content/lang/misc/aboutproject.en.php');
//else include_once($SERVER_ROOT . '/content/lang/misc/aboutproject.' . $LANG_TAG . '.php');
?>
<!DOCTYPE html>
<html lang="<?= $LANG_TAG ?>">
	<head>
		<title><?= "Data Sharing" ?></title>
		<?php

		include_once($SERVER_ROOT.'/includes/head.php');
		?>
	</head>
	<body>
		<?php
		$displayLeftMenu = false;
		include($SERVER_ROOT.'/includes/header.php');
		?>
		<div class="navpath">
			<a href="../index.php"><?= "Home" ?></a> &gt;&gt;
			<b><?= "Data Sharing" ?></b>
		</div>
		<!-- This is inner text! -->
		<div role="main" id="innertext">
			<h1 class="page-heading"><?= "Data Sharing" ?></h1>
				<div style="text-align:left;"><img src="../images/layout/moi adult.PNG" style="width:250px" /></div>
				<h2>Moi genome</h2>
				<p>In 2022 we sequenced the moi genome to support a project using DNA methylation as an additional method for ageing moi. We partnered with genomics aotearoa to house this genome.</p>
				<h2>Poepoe et al 2025</h2>
				<p>In 2025, NK8 published the article “<a href="https://royalsocietypublishing.org/rspb/article/292/2061/20252028/366109/Co-creating-intergenerational-knowledge-about" target="_blank">Co-creating intergenerational knowledge about Hawaiian moi (Polydactylus sexfilis) reproductive cycles in a changing climate</a>” in Proceedings of the Royal Society B, which details their collaborative approach to generating knowledge and the value of this process for effective and long-term stewardship of moi fish.</p>
			<p>
				Electronic Supplementary Materials are available below:
			</p>
			<div id="innertext">
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/Poepoe_et_al_2025_Electronic_Supplementary_Materials_updated-2-9-26.pdf'?>" target="_blank" >Tables and Figures #1-10</a>
				</li>
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/Supplementary_10ab_Data-Tables.xlsx'?>" target="_blank" >Raw data</a>
				</li>
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/FINAL_Supplementary_9_Rmarkdown.Rmd'?>" target="_blank" >R-Markdown file</a>
				</li>
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/Poepoe_et.al_README.txt'?>" target="_blank" >README file</a>
				</li>
			</div>
			<p>Raw data individual csv files</p>
				<div id="innertext" style="margin-bottom:30px">
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/10a_raw-data.csv'?>" target="_blank" >10a_raw-data.csv</a>
				</li>
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/10a_all-analysis.csv'?>" target="_blank" >10a_all-analysis.csv</a>
				</li>
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/10a_p.csv'?>" target="_blank" >10a_p.csv</a>
				</li>
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/10b_raw-data.csv'?>" target="_blank" >10b_raw-data.csv</a>
				</li>
				<li>
					<a href="<?= $CLIENT_ROOT . '/content/docs/10b_all-analysis.csv'?>" target="_blank" >10b_all-analysis.csv</a>
				</li>
				</div>
		</div>
		<?php
		include($SERVER_ROOT.'/includes/footer.php');
		?>
	</body>
</html>
