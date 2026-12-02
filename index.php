<?php
include_once('config/symbini.php');
if($LANG_TAG == 'en' || !file_exists($SERVER_ROOT.'/content/lang/templates/index.'.$LANG_TAG.'.php')) include_once($SERVER_ROOT.'/content/lang/templates/index.en.php');
else include_once($SERVER_ROOT.'/content/lang/templates/index.'.$LANG_TAG.'.php');
header('Content-Type: text/html; charset=' . $CHARSET);
?>
<!DOCTYPE html>
<html lang="<?php echo $LANG_TAG ?>">
<head>
	<title><?php echo $DEFAULT_TITLE; ?> <?php echo $LANG['HOME']; ?></title>
	<?php
	include_once($SERVER_ROOT . '/includes/head.php');
	include_once($SERVER_ROOT . '/includes/googleanalytics.php');
	?>
</head>
<body>
	<?php
	include($SERVER_ROOT . '/includes/header.php');
	?>
	<div class="navpath"></div>
	<main id="innertext">
		<h1 class="page-heading"><?= $DEFAULT_TITLE . ' ' . $LANG['HOME']; ?></h1>
		<!--
		<?php
		if($LANG_TAG == 'es'){
			?>
			<div>
				<h1 class="headline">Bienvenidos</h1>
				<p>Este portal de datos se ha establecido para promover la colaboración... Reemplazar con texto introductorio en inglés</p>
			</div>
			<?php
		}
		elseif($LANG_TAG == 'fr'){
			?>
			<div>
				<h1 class="headline">Bienvenue</h1>
				<p>Ce portail de données a été créé pour promouvoir la collaboration... Remplacer par le texte d'introduction en anglais</p>
			</div>
			<?php
		}
		else{
			//Default Language
			?>
		-->
			<div>
				<h1>Welcome</h1>
				<p>
					Our collective, named <i>Nā Kai ʻEwalu</i> ("The Eight Currents", NK8) is an Indigenous-led collective of lawaiʻa (fishers), 
					kūpuna (elders), mākua (parents), ʻōpio (youth), and research partners working together to strengthen marine stewardship across Hawaiʻi. 
					Convened by Kuaʻāina Ulu ʻAuamo (KUA) under the guidance of Uncle Mac Poepoe, NK8 is founded on the understanding that ocean health depends 
					on the continued practice and transmission of Indigenous relationships, responsibilities, and ways of knowing. We model an indigenous-led 
					monitoring-to-management pipeline, sensitive to rapid and place-based change, to study pressing environmental and resource management 
					questions across the island chain of Hawaiʻi. Our two active projects focus on monitoring ʻamaʻama and moi.
				</p>
				<p>
					This data portal has been established to steward data relating to Nā Kai 'Ewalu monitoring projects and scientific publications. 
					Our project data are indexed on our "Data Sharing" page and community members and researchers can request data access through the 
					“Data access requests” tab in the menu above.
				</p>
			</div>
		<!--
			<?php
		}
		?>
		-->
		<div style="text-align: center;margin-bottom:2rem"><img src="images/layout/groupphoto.png" style="width:700px" /></div>

	</main>
	<?php
	include($SERVER_ROOT . '/includes/footer.php');
	?>
</body>
</html>
