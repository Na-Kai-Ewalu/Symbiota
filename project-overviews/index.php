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
		<title><?= "Project Overviews" ?></title>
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
			<b><?= "Project Overviews" ?></b>
		</div>
		<!-- This is inner text! -->
		<div role="main" id="innertext" style="margin-bottom:2rem">
			<h1 class="page-heading"><?= "Project Overviews" ?></h1>
				<h2>ʻAmaʻama Project (2024-Present)</h2>
					<p>Alarming disruptions to local ʻamaʻama (<i>Mugil cephalus</i>) migration and spawning patterns convinced NK8 to shift their efforts from moi 
					fish to ʻamaʻama. ʻAmaʻama stewardship challenges highlight the pressures facing varied coastal ecosystems as these fish move across oceans, 
					estuaries, and rivers during their lifetime and migrate seasonally to forage. ʻAmaʻama are a bioculturally important subsistence species in 
					Hawaiʻi, which are referenced in ‘ōlelo noʻeau (Hawaiian proverbs and traditional ecological knowledge); for example, “Ka iʻa kā wāwae o Hīlia” 
					testifies to the historic abundance of this fish, which is no longer the case today as they face habitat reduction, changes to food availability, 
					hatchery introductions from genetically unverified stock, and competition with introduced “Kanda” mullet species (<i>Osteomugil engeli</i>).</p>
				<h2>Moi Project (2021-2026)</h2>
					<p>Moi (<i>Polydactylus sexfilis</i>) is a highly valued resource species in Hawaiʻi, traditionally monitored by lawaiʻa (fishers) and konohiki 
					(managers of ahupuaʻa land divisions). Moi experienced significant declines in the mid-20th century, prompting a seasonal fishing ban aligned 
					with then-recorded spawning periods. Master lawaiʻa and konohiki, Uncle Mac Poepoe, recently observed spawning season changes, likely due to 
					habitat degradation and environmental stressors, indicating that the ban is not effective for protecting moi during extended spawning periods. 
					In response, Uncle Mac formed Nā Kai ʻEwalu, a collective of lawaiʻa including all the Community Based Subsistence Fishing Areas in Hawaiʻi, 
					to study these changes across islands.</p>
				<p><b>For this project Nā Kai ʻEwalu aim to: 
					<br>(1) Articulate our research process and approach
					<br>(2) Inform co-management of CBSFAʻs by tracking dynamic spawning patterns and age-at-maturity for moi.</b></p>
				<p><a href="https://royalsocietypublishing.org/rspb/article/292/2061/20252028/366109/Co-creating-intergenerational-knowledge-about target="_blank">Poepoe et al. (2025)</a> 
					details Nā Kai ʻEwaluʻs research process, priorities and methodologies rooted in Indigenous knowledge and driven by Kanaka ʻŌiwi (Native Hawaiians). 
					We showcase our approach: a synchronized lawaiʻa monitoring network and trans-disciplinary collaboration to inform effective fishing regulations and 
					adaptive management in the face of an uncertain climate and human coastal impact. Our Indigenous-led research uses traditional knowledge and conventional 
					biology to steward biocultural resources, offering a model for fisheries management globally.
				</p>
				<div style="text-align: center;margin-bottom:2rem"><img src="../images/layout/moi_nk8_poster.JPG" style="width:700px" /></div>
				<p><b>Poepoe et al. (in prep)</b> will track dynamic spawning patterns and age-at-maturity for moi by triangulating across Indigenous Knowledge, 
				epigenetics, otolith ageing and hatchery records.</p>
		</div>
		<?php
		include($SERVER_ROOT.'/includes/footer.php');
		?>
	</body>
</html>