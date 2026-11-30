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
		<title><?= "Active Members" ?></title>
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
			<b><?= "Active Members" ?></b>
		</div>
		<!-- This is inner text! -->
		<div role="main" id="innertext">
			<h1 class="page-heading"><?= "Active Members" ?></h1>
			<h2>KŪPUNA (Grandparent Generation)</h2>
				<h3>Kelson "Uncle Mac" Poepoe</h3>
				<p>I am a lawaiʻa from Molokaʻi. I fish the way my kūpuna taught me. Families like mine feel a sense of responsibility to steward what the ocean gives us. Our actions are based on kilo – careful observations. I am happy to pass on my knowledge to the next generation. But for that sharing of knowledge to take place, there first has to be respect for indigenous knowledge. Over the past 40+years, Iʻve been working with the next generation of lawaiʻa and stewards from across Hawaiʻi because to pass these traditions and to inspire lawaiʻa pono (proper, moral, equitable).</p>
				<h3>Keliʻi Alapaʻi</h3>
				<p>I am a lawaiʻa from the ahupua'a of Hāʻena, Kaua`i. Raised and taught the traditional practices used by kūpuna and the late Thomas Hashimoto, who was the last of the master lawaiʻa from Hāʻena. My ʻohana lives off the land and sea. We need to pass on our ʻike to our children so they can carry on our gathering traditions and knowledge that was passed on to us.</p>
			<h2>MĀKUA (Parent, Aunt and Uncle Generation)</h2>
				<h3>Kēhau Springer</h3>
				<p>No Kaimukī, Oʻahu mai au akā noho wau me kuʻu ʻohana ma Keaʻau, Puna, Hawaiʻi (Iʻm from Kaimukī, Oʻahu but I live with my family in Keaʻau, Puna, Hawaiʻi). Iʻve been fortunate to work in ocean conservation for over 20 years and have had the honor of learning from and working alongside Uncle Mac Poepoe for more than 15 years, as his student and collaborator in developing programs that perpetuate traditional Hawaiian resource management practices. My doctoral research builds upon these experiences and explores how Kanaka ʻŌiwi governing authority is shaped and negotiated within contemporary ocean governance in Hawaiʻi.</p>
				<h3>Hiʻilei Kawelo</h3>
				<p>I am a fifth generation wahine (woman) lawaiʻa from Kawahaokamanō (Kāneʻohe Bay) and 25 years as a kiaʻi loko (fishpond guardian/caretaker) of Heʻeia Fishpond. My ʻohana roots are in Kaʻalaea and Kahaluʻu ahupuaʻa and grew up learning to gather and harvesting all different kinds of ocean resources from our bay.</p>
				<h3>Nākoa Goo</h3>
				<p>I am a marine scientist and lawaiʻa from Puna, Hawaiʻi currently working at the Hawai'i Institute of Marine Biology. My doctoral research is focused on foraging ecology and the cultural significance of native forage fishes in estuaries throughout Hawai‘i.  As a member of the Akau ‘ohana (family), my heritage is strongly linked to the Kawaihae region of Hawai‘i island. I currently collaborate with communities throughout Hawai‘i to support projects focused on management and stewardship of marine resources.</p>
				<h3>Pekelo Lind</h3>
				<p>I was born in Hāna and raised in Kīpahulu my whole life. I was fortunate to grow up under the wings of my late father, John Kimokeo Lind, whose moʻolelo, lessons, and mastery, molded me into who I am today. I am a generational subsistence lawaiʻa, hunter, gatherer, and farmer. At a young age, I learned the importance of kilo and began applying it to almost every aspect of my life. Through the practice of kilo, I was able to notice changes in our nearshore species and document place-based spawning periods of specific and significant species that inspired some of the rules in the Kīpahulu Community-Based Subsistence Fishing Area. Uncle Mac Poepoe has deepened my understanding about kanaka science when it comes to the moi lifecycle, and how we can use this science to understand the various changes occurring. I am passionate about raising awareness of place-based kilo and monitoring, grounded in indigenous knowledge, to inspire and empower individuals across our paeʻāina to make a meaningful difference in their communities.</p>
				<h3>Kāneholani Lind</h3>
				<p>I am a lineal descendant of Maui Hikina, Hawaiian practitioner, subsistence fisherman, kalo farmer, hunter, father, and community member in the rural village of Kīpahulu. I have inherited knowledge from my father, John Kimokeo Lind, the late Konohiki of Kīpahulu Moku, inspired to mālama our fish and ocean resources in perpetuity.</p>
				<h3>Will Maʻe-Huihui</h3>
				<p>My name is William Maʻe-Huihui, born in Hilo raised in a commercial fishing family. I fished from Pohoiki, Hilo, Kawaihae, Kona, all the way to Miloliʻi. I learned the fishing practices of each community through ʻohana ties to the area. As I got older I noticed a decline in fishing and wanted to help make a difference to mālama our oceans. I am honored to have met such amazing people in my journey that want to help replenish our ocean resources. Under the tutelage of uncle Mac Poepoe and Mohala Nā Konohiki (apprenticement program) I was able to join these amazing lawaiʻa to share our collective knowledge, with this Moi Collective ohana I have learned not only more about Moi and their life cycle but also their correlation between the other Hawaiian Islands.</p>
				<h3>Laila Kaupu</h3>
				<p>ʻO wau o Laila Kaupu. No Omokaʻa mai au. Noho au ma Hoʻōpūloa-Miloliʻi. I am Laila Kaupu. Iʻm from Omokaʻa. I live in Hoʻōpūloa-Miloliʻi. I am a 5th generation ʻōpelu (Decapterus pinnulatus) lawaiʻa practitioner of Miloliʻi, a steward of ʻohana ʻāina (family land) Omokaʻa, an apprentice for Mohala Nā Konohiki Miloliʻi, and haumāna (student) of Nā Kai ʻEwalu both under the keen guidance of Uncle Mac Poepoe.</p>
				<h3>Makani Gregg</h3>
				<p>I am originally from Kailua and Waimānalo, Oʻahu and now living in Pohoiki, Puna, Hawaiʻi. I am aloha ʻāina (patriot/practitioner that acts upon love of land) and practice all different things mauka (inland) to makai (ocean). My community that I mostly serve is lower Puna, Pohoiki to Kalapana but I do kōkua (help) in other communities across Hawaiʻi.</p>
				<h3>Kanoe Alapaʻi-Hashimoto</h3>
				<p>Aloha, I am born and raised from Kauaʻi, moku (district) of Haleleʻa, Hāʻena Ahupuaʻa. Grandson to the late Thomas Hashimoto and student of Hawaiian traditional gathering practices.</p>
				<h3>Alex Connelly</h3>
				<p>Iʻm from Koʻolau Poko, Oʻahu and have worked for Kuaʻāina Ulu ʻAuamo since 2011 to support E Alu Pū, a learning network and movement for community-based natural resources management that Uncle Mac founded in 2003.</p>
				<h3>Mikey Kyser</h3>
				<p>Aloha kakou, I’m from Puna, Hawaii and raised in the ahupua’a of Opihikao, Kauaea and Kalapana. Lawai’a was passed down to me from my father, uncles, cousins and generations before. I’m currently working in Aina based stewardship along puna makai to safeguard the once widely known traditions and practices of our kupuna’s.</p>
				<h3>Laʻa Poepoe</h3>
				<p> I am a native molokai lawaiʻa working on integrating traditional fisheries knowledge, institutional scientific methodology, and public policy advocacy in support of place-based customary practices and our relationships with land and ocean ecosystems.</p>				
			<h2>ʻŌPIO (Youth Generation)</h2>
				<h3>Marina Dewinara Luccioni</h3>
				<p>I am Corsican-Indonesian from Central Java and the Cinarca region of Corsica. My upbringing as Corsican diaspora, going to school in London and spending summers in the village of Sari D’Orcinu with my Corsican grandparents, exposed me to varied cultures and worldviews for how to live with and care for our ocean, maquis, and mountains. My parents named me ‘Marina’ because the ocean connects their islands on opposite sides of the world and I continue to work in this bridging role, translating across the different worldviews and places. I currently live in Half Moon Bay, California where my PhD Dissertation explores how Indigenous community-led environmental governance can be supported by chemical and molecular ecology, and the roles and responsibilities of the “scientist” in these settings. I have been mentored by Uncle Mac Poepoe since 2018 and am so grateful to learn with Nā Kai ‘Ewalu as part of our exchange across knowledges, generations, and islands.</p>
				<h3>Kahaku Poepoe</h3>
				<p>I am a lawaiʻa from Molokaʻi, and represent the third generation of the Poepoe ʻOhana in the intergenerational knowledge exchange that is Nā Kai ʻEwalu. My practice is steeped in kilo and culture I learned in my upbringing from my elders. Molokaʻi is a special island, learning to live off the land and sea is crucial to our lifestyle. I am currently in the Sustainable Fisheries Master’s Program at UH Mānoa studying the migration patterns of native ʻAmaʻama/ʻAnae, and am a fellow with the Castle Foundation working to co-produce my research with local communities. In addition to my role as a haumāna, I also work for Kuaʻāina Ulu ʻAuamo (KUA) as the Oral History Project Coordinator, working toward recording the histories of our kūpuna at the request of the E Alu Pū council.</p>
				<h3>Grace Golis-Bautista</h3>
				<p>I was born and raised in Kahaluʻu and Mānana on Oʻahu. I am a part of the conservation crew at Kakoʻo ʻŌiwi in Heʻeia and Kuhialoko in Waiawa Kai. I had the opportunity of a hybrid education which allowed for aina and ocean based learning. Additionally, being raised by an ohana of lawaia and surfers I was fortunate to learn the importance of resource management and the value of our ocean from a young age. I continue to apply these lessons throughout my career as Indigenous knowledge is the foundation of our work crews' training for the management of ahupuaʻa systems. Through collaborations with various agencies, some including the University of Hawaiʻi (Sustainable Fisheries Program), DAR, HEEIA NERR and now Na Kai Ewalu, I am fortunate to bridge these teachings with Western science to establish effective management practices that feed our communities and ensure the preservation of Hawaii’s native species and culture.</p>
				<h3>Makanaonalani Kiakona</h3>
				<p>I am from Waikāne and Hakipuʻu on the mokupuni of Oʻahu. It was the combination of how I was raised and where I grew up that grounded me to aina and connected me to the ocean. Seeing the environment around me change encouraged me to make a difference, which pushed me to obtain a bachelors degree at California State Polytechnic University at Humboldt in Wildlife Conservation and Management. This lead me to where I am today, working on the conservation crew at Kakoo Oiwi and Kuhialoko. I am fortunate enough to do more then what I set out to do. This includes training in ahupuaʻa systems and understanding natural resource management with indigenous knowledge being at the forefront, collaborating with agencies such as DAR, Heeia NERR, and University of Hawaii at Manoa (sustainable fisheries program), and contributing to the revitalization of aina for the future generations of Hawaii.</p>
				<h3>Iokepa Miner</h3>
				<p>Born and raised in Kamananui, Oʻahu (Waiālua moku), I was shaped by the summits, shores, and families dedicated to conserving and perpetuating Hawai‘i amid on an island battling the most urbanization and resource decline. From as a child, I learned the urgency of revitalizing Hawaiian resources and knowledge through ahupua‘a-wide management. With a degree from UH Hilo, 15 years of professional work in conservation, and upbringing being raised, fed, and taught across Hawai’i I have spent my lifetime stewarding ‘āina.  I live on-site at Kuhialoko, our ‘ohana organization dedicated to perpetuating traditional, ‘ohana-based knowledge from mauka to makai by pushing traditional knowledge into modern thinking and scientific modeling. My work manages, teaches, and revitalizes place-based, ahupua‘a systems across Hawai‘i via collaborations with state agencies, UH Mānoa fisheries, West O‘ahu math and sustainable community food systems programs, Kula Kaiapuni, and local nonprofits, while serving the board for Hʻ’eia NERRS research advisory committee.</p>
				<h3>Dorian Golis-Bautista</h3>
				<p>I was born on Oahu and raised in Mānana and Kahalu'u.  Most of my childhood was spent with my family hunting and eating from the ocean.  Through hybrid education I was able to spend more time outside of the normal classroom setting and actually out in the elements and on āina.  I work on the Conservation Crew in He'eia at Kakoo Oiwi as well as at Kuhialoko in Waiawa, Puuloa.  Specializing in Ahupuaa Systems our work is deeply rooted in indigenous knowledge using western science as a secondary.  Some of our collaborators include UH (Sustainable Fisheries Program), DAR, HEEIA NERR, and The Nature Conservancy who we all work in conjunction with to ensure the existence of our natural resources for future generations.</p>
				<h3>Nakoaakeakua Kuamo’o-Mendiola</h3>
				<p>I am from Panaewa on Hawaii Island. I was raised on aina, and come from a family of mahiai and lawaia who instilled in me the value of farming, hunting, and fishing to feed our ohana and community. Additionally as a competitive surfer I am able to build my connection to the ocean by reading and understanding the conditions and tracking winds, tides and swells. These experiences led me to a career in conservation at Kakoo Oiwi in Heeia and Kuhialoko in Waiawa Kai on Oahu. I now have the opportunity to collaborate on different projects with DAR, Heeia NERR, University of Hawaii (Sustainable Fisheries Program), and Na Kai Ewalu to continue these values taught to me by my kupuna to feed and now educate communities on protecting our native species.</p>
		</div>
		<?php
		include($SERVER_ROOT.'/includes/footer.php');
		?>
	</body>
</html>