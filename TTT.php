<!DOCTYPE HTML PUBLIC "-//W3C/DTD HTML 4.01 Transitional//EN
"http://www.w3.org/TR/html4/loose.dtd">
<?php

/* TTT Version 5.0, 7.2016 JZ */
/* Dazu gehörige Image-Files:
•	red_x.L.png			.M.	.S.
•	blue_o.L.png		.M.	.S.
•	red_x_bold.L.png	.M.	.S.
•	blue_o_bold.L.png	.M.	.S.
•	red_x_yellow.L.png	.M.	.S.
•	blue_o_yellow.L.png	.M.	.S.

	Vorläufig hat immer der Benutzer den ersten Zug [X].
	Er kann deshalb selbst in der höchsten Stufe (10) gewinnen.
	Siehe nachfolgenden Artikel «Qubic»; Oren Patashnik hat 1980 bewiesen, 
	dass der Erste immer gewinnen kann, wenn er optimal spielt!
	
	Das Programm antwortet dann mit [O] und zeigt an, mit welchem Level es den Zug gefunden hat.
	Das Programm kann aber auch mit einem tieferen Level (1...9) laufen (1 = Zufall!)
	und überspringt dann die komplizierteren Such-Algorithmen.
	Im Gegensatz zur Beschreibung im Qubic-Artikel sucht es nicht mehrere Züge voraus,
	sondern analysiert nur die vorliegende Konstellation nach Patterns (z. B. OO•O),
	deshalb reagiert es auch ziemlich schnell mit einem Antwortzug,
	ohne dass zuerst der vom Benutzer gewählte Zug separat angezeigt werden muss.
	Beispiel: Hat der Gegner eine «Gabel» mit 2 und 2 Steinen (z. B. •XX• + ••XX), 
	so dass der Computer gegen 2mal •XXX nichts ausrichten kann und der Benutzer damit sicher gewinnt? 
	Dies wird aber erst ab Level "5" geprüft.
	
	Es kann beliebig viele Züge zurück nehmen und von dort weiter fahren.
	Das ist praktisch, weil man dann den Computer-Zug als seinen eigenen übernehmen kann.
	
	Positionsbezeichnung ist die Summe von:
	Ebene von unten nach oben: 		100, 200, 300, 400
	Reihe von vorn nach hinten:		 10,  20,  30,  40
	Zelle von links nach rechts:	  1,   2,   3,   4
	Die Punkte laufen also von 111 bis 444
	(nicht nötig, wenn man einfach so spielt, jedoch zum Verständnis der "Strategie"-Angabe)
	
	Es gibt 76 Reihen (oder Linien) je durch 4 Punkte.
	Leere Punkte = 0, User = 1, Computer = 10.
	Die Summe der 4 Punkte einer Reihe erlaubt eine schnelle Analyse,
	z.B. 3 bedeutet 3x1 + 0, d.h. X X X und der 4. leer, der Benutzer kann dort also gewinnen
	(falls ihm das Programm nicht zuvorkommt).
	
*/

/***
A Perfect Qubic-Playing Program
by Roberto Waldteufel

	http://www.wylliedraughts.com/Qubic.htm

The game of Qubic is a 3-dimensional version of the familiar game of Noughts & Crosses 
(Tic Tac Toe in America). 
Unlike its trivial 2-dimensional sibling, Qubic is a difficult and moderately complex game. 
The aim is to get 4 in a row in any direction within a 4x4x4 cube.

The game was studied by Oren Patashnik, who published 

	"Qubic: 4x4x4 Tic-Tac-Toe", in Mathematics Magazine, 53(4):202—216, September 1980, 

proving that Qubic is a first person win when played perfectly. 
In 1992 Victor Allis and Patrick Schoo wrote the first Qubic computer program 
guaranteed to win when playing first under tournament conditions. 
This program has never been made public, but has competed in the Computer Games Olympiad, 
winning all the games where it played first and also about half the games where it played second, 
which was sufficient to win a gold medal. 
Subsequently they published their paper on solving the game, and it was removed 
from the list of games at future Olympiads.

In September 2004 your webmaster independantly solved the game of Qubic and wrote the program offered here. 
It playes perfectly in the sense that it always wins when it goes first, 
but it does not necessarily find the shortest win. 
The ZIP file is about 2 MB, and the unzipped files will occupy about 5 MB of hard disc space. 
Simply unzip and run the file Qubic.exe .

	http://www.wylliedraughts.com/QUBIC.ZIP

Enjoy :o) 
***/

/***
Die vorliegende HTML/PHP-Version wurde unabhängig von obigen Informationen entwickelt von
Jörg Zurkirchen, Zürich, © 2016, mail-to (colon) ssft (at) gmx (dot) net
***/

/*	Wie man gegen das vorliegende Programm gewinnen kann:
	Level 10:
	 #	  X	 	 O  Strat
	 1.	 441 	111	1/10 Zufall
	 2.	 444 	411	3/10  (x•o)
	 3.	 141 	414	3/10  (x•o)
	 4.	 442 	443		  (xxx•)
	 5.	 241 	341		  (xxx•) 
	 6.	 242 	343		  (xxx•)	ich habe 2 Gabeln!
	 7.	 342 	142		  (xxx•)	Kann nur eine Gabel blockieren!
	 8.	 243 	244		  (xxx•)	Kann leider nur einmal sperren... 
	 9.	 144
	
	BRAVO, du hast gewonnen in 9 Zügen gegen Level 10! :-)

		
	(gespielt mit QUBIC und TTT parallel, die Antwort des einen Programms in das andere eingegeben)
	-> Das Programm spielt also ziemlich stark, selbst wenn es nicht den ersten Zug hat!
	Der erste Antwortzug ist ein Zufallszug, deshalb kommt als 4. Gegenzug entweder Strategie 5 oder 10;
	ab dem 5. Zug muss das Programm nur noch defensiv spielen und sieht beim vorletzten Zug ein, dass es verloren hat.
*/

$info = $warn = $warn2 = $warn3 = $strat = ""; $winner = $step = 0;

$xyz = array(1 => 441, 442, 443, 444,	// used only for displaying information,
				  431, 432, 433, 434,	// the internal positions being 1 thru 64
				  421, 422, 423, 424,  
				  411, 412, 413, 414,
				  341, 342, 343, 344,  
				  331, 332, 333, 334,
				  321, 322, 323, 324,  
				  311, 312, 313, 314,
				  241, 242, 243, 244,  
				  231, 232, 233, 234,
				  221, 222, 223, 224,  
				  211, 212, 213, 214,
				  141, 142, 143, 144,  
				  131, 132, 133, 134,
				  121, 122, 123, 124,  
				  111, 112, 113, 114,
			);

$bar = array(1 => array(1 =>  1,  2,  3,  4),	// X	1
				  array(1 =>  5,  6,  7,  8),	// x'	2
				  array(1 =>  9, 10, 11, 12),	// x'	3
				  array(1 => 13, 14, 15, 16),	// X	4
				  
				  array(1 => 17, 18, 19, 20),	// x'	5
				  array(1 => 21, 22, 23, 24),	// x	6
				  array(1 => 25, 26, 27, 28),	// x	7
				  array(1 => 29, 30, 31, 32),	// x'	8
				  
				  array(1 => 33, 34, 35, 36),	// x'	9
				  array(1 => 37, 38, 39, 40),	// x	10
				  array(1 => 41, 42, 43, 44),	// x	11
				  array(1 => 45, 46, 47, 48),	// x'	12
				  
				  array(1 => 49, 50, 51, 52),	// X	13
				  array(1 => 53, 54, 55, 56),	// x'	14
				  array(1 => 57, 58, 59, 60),	// x'	15
				  array(1 => 61, 62, 63, 64),	// X	16
				  
				  array(1 =>  1,  5,  9, 13),	// Y	17
				  array(1 => 17, 21, 25, 29),	// y'	18
				  array(1 => 33, 37, 41, 45),	// y'	19
				  array(1 => 49, 53, 57, 61),	// Y	20
				  
				  array(1 =>  2,  6, 10, 14),	// y'	21
				  array(1 => 18, 22, 26, 30),	// y	22
				  array(1 => 34, 38, 42, 46),	// y	23
				  array(1 => 50, 54, 58, 62),	// y'	24
				  
				  array(1 =>  3,  7, 11, 15),	// y'	25
				  array(1 => 19, 23, 27, 31),	// y	26
				  array(1 => 35, 39, 43, 47),	// y	27
				  array(1 => 51, 55, 59, 63),	// y'	28
				  
				  array(1 =>  4,  8, 12, 16),	// Y	29
				  array(1 => 20, 24, 28, 32),	// y'	30
				  array(1 => 36, 40, 44, 48),	// y'	31
				  array(1 => 52, 56, 60, 64),	// Y	32
				  
				  array(1 =>  1, 17, 33, 49),	// Z	33
				  array(1 =>  2, 18, 34, 50),	// z'	34
				  array(1 =>  3, 19, 35, 51),	// z'	35
				  array(1 =>  4, 20, 36, 52),	// Z	36
				  
				  array(1 =>  5, 21, 37, 53),	// z'	37
				  array(1 =>  6, 22, 38, 54),	// z	38
				  array(1 =>  7, 23, 39, 55),	// z	39
				  array(1 =>  8, 24, 40, 56),	// z'	40
				  
				  array(1 =>  9, 25, 41, 57),	// z'	41
				  array(1 => 10, 26, 42, 58),	// z	42
				  array(1 => 11, 27, 43, 59),	// z	43
				  array(1 => 12, 28, 44, 60),	// z'	44
				  
				  array(1 => 13, 29, 45, 61),	// Z	45
				  array(1 => 14, 30, 46, 62),	// z'	46
				  array(1 => 15, 31, 47, 63),	// z'	47
				  array(1 => 16, 32, 48, 64),	// Z	48
				  
				  array(1 =>  1,  6, 11, 16),	// XY	49
				  array(1 => 17, 22, 27, 32),	// xy	50
				  array(1 => 33, 38, 43, 48),	// xy	51
				  array(1 => 49, 54, 59, 64),	// XY	52
				  
				  array(1 =>  4,  7, 10, 13),	// XY	53
				  array(1 => 20, 23, 26, 29),	// xy	54
				  array(1 => 36, 39, 42, 45),	// xy	55
				  array(1 => 52, 55, 58, 61),	// XY	56
				  
				  array(1 =>  1, 21, 41, 61),	// XZ	57
				  array(1 =>  2, 22, 42, 62),	// xz	58
				  array(1 =>  3, 23, 43, 63),	// xz	59
				  array(1 =>  4, 24, 44, 64),	// XZ	60
				  
				  array(1 => 13, 25, 37, 49),	// XZ	61
				  array(1 => 14, 26, 38, 50),	// xz	62
				  array(1 => 15, 27, 39, 51),	// xz	63
				  array(1 => 16, 28, 40, 52),	// XZ	64
				  
				  array(1 =>  1, 18, 35, 52),	// YZ	65
				  array(1 =>  5, 22, 39, 56),	// yz	66
				  array(1 =>  9, 26, 43, 60),	// yz	67
				  array(1 => 13, 30, 47, 64),	// YZ	68
				  
				  array(1 =>  4, 19, 34, 49),	// YZ	69
				  array(1 =>  8, 23, 38, 53),	// yz	70
				  array(1 => 12, 27, 42, 57),	// yz	71
				  array(1 => 16, 31, 46, 61),	// YZ	72
				  
				  array(1 =>  1, 22, 43, 64),	// XYZ	73
				  array(1 =>  4, 23, 42, 61),	// XYZ	74
				  array(1 => 13, 26, 39, 52),	// XYZ	75
				  array(1 => 16, 27, 38, 49),	// XYZ	76
			);

$pos = $histx = $histo = $poshintx = $poshinto = array(0 => 0);
for ($i = 1; $i <= 64; $i++) {$pos[$i] = $poshintx[$i] = $poshinto[$i] = 0;}
// 0 = empty, 1 = user; 10 = computer

for ($i = 1; $i <= 32; $i++) {$histx[$i] = $histo[$i] = 0;}

$priopos = array(0, 	// priority for checking free positions
					 1,  4, 13, 16, 49, 52, 61, 64,	// 7 bars each
					22, 23, 26, 27, 38, 39, 42, 43,
					 2,  3,  5,  8,  9, 12, 14, 15,	// 4 bars each
					17, 20, 29, 32, 33, 36, 45, 48,
					50, 51, 53, 56, 57, 60, 62, 63,
					 6,  7, 10, 11, 54, 55, 58, 59,
					18, 19, 21, 24, 25, 28, 30, 31,
					34, 35, 37, 40, 41, 44, 46, 47,
			);

//	note, which bars go thru pos.i (count in $posbar.i.0 == 7 or 4)
//	and which pos.i are priority pos (qpri.i = 1 or 0)
$posbar = array(array(0)); $qpri = array(0);
for ($i = 1; $i <= 64; $i++) 
{
	$posbar[$i][0] = 0;	// number of bars going thru pos.i (= 7 or 4)
	$qpri[$i] = 0;		// is q.i a priority position?
}

for ($i = 1; $i <= 16; $i++) 
{
	$qpri[$priopos[$i]] = 1;	// pos.n is a priority position
}

$barsum = array(0);
for ($i = 1; $i <= 76; $i++) 
{	
	for ($j = 1; $j <= 4; $j++) 
	{	
		$k = $bar[$i][$j];
		$s = ++$posbar[$k][0];
		$posbar[$k][$s] = $i;
	}
	$barsum[$i] = 0;
}

if(isset($_GET["z"])) {$z = $_GET["z"];}	// memory of x and o positions in URL parm ?z=
else {$z = "";}

$back = isset($_GET["back"]);				// user has clicked on "back"

$hint = isset($_GET["hint"]);				// user has clicked on "hint"

if(isset($_GET["level"])) {$level = $_GET["level"];}	// user has selected program level (1...10)
else {$level = 10;}		// default if none selected

if(isset($_GET["size"])) {$size = $_GET["size"];}		// user has selected box size (S, M, L)
else {$size = ""; goto finish;}		// default if none selected

if(isset($_GET["test"])) {$test = $_GET["test"];}	// test can only be set in URL parm, e.g. ?test=64 (pos #)
else {$test = null;}	

if ($test > "")		// test:  display all bars going thru pos.test 
{
	$winner = 3; $step = 0;
	$i1 = $posbar[$test][0];
	for ($i = 1; $i <= $i1; $i++)
	{
		$r = $posbar[$test][$i];
		for ($j = 1; $j <= 4; $j++)
		{
			$p = $bar[$r][$j];
			if ($pos[$p] == 0) {$pos[$p] = 10;}
			else 			   {$pos[$p] = 1;};
		}
	};
	goto finish;
}

// analyze Parameter z
$y     = $z;
$step  = 0;
//$histx = $histo = array(0)
while (strlen($y) > 0)
{
	$m = substr($y,0,1);	// mode == 'x' or 'o'
	$y = substr($y,1);		// remove it
	$t = substr($y,0,1);	// first digit
	$y = substr($y,1);		// remove it
	if ($m == 'x')
	{	
		$step++;
		$u = substr($y,0,1);	// another digit?
		if ($u < 'a') {$histx[$step] = $t . $u; $y = substr($y,1);}
		else 		  {$histx[$step] = $t;};
	}
	else 
	{	// $u == 'o'
		$u = substr($y,0,1);	// another digit?
		if ($u < 'a') {$histo[$step] = $t . $u; $y = substr($y,1);}
		else 		  {$histo[$step] = $t;};
	}
}

for ($i = 1; $i < $step; $i++)
{	
	$pos[$histx[$i]] = 1;
	$pos[$histo[$i]] = 10;
}
	$pos[$histx[$step]] = 1;
	if ($histo[$step] != 0) {$pos[$histo[$step]] = 10;}

if ($back)
{
	$pos[$histx[$step]] = 0; $pos[$histo[$step]] = 0;
	$step--;
	$z = "";	// refresh $z
	
	for ($i = 1; $i <= $step; $i++)
	{
		$z = $z . "x" . $histx[$i] . "o" . $histo[$i];
	}
}

$xmax = $omax = 0;	// max bar sum of only x's or only o's
for ($i = 1; $i <= 76; $i++) 
{	
	$x = $o = 0;	// bar sum of x's or o's
	$p = $pos[$bar[$i][1]]; if ($p == 1) {$x++;} elseif ($p == 10) {$o += 10;}
	$p = $pos[$bar[$i][2]]; if ($p == 1) {$x++;} elseif ($p == 10) {$o += 10;}
	$p = $pos[$bar[$i][3]]; if ($p == 1) {$x++;} elseif ($p == 10) {$o += 10;}
	$p = $pos[$bar[$i][4]]; if ($p == 1) {$x++;} elseif ($p == 10) {$o += 10;}
	$barsum[$i] = $x + $o;
	if (($o == 0) && ($x > $xmax)) {$xmax = $x;}
	if (($x == 0) && ($o > $omax)) {$omax = $o;}
}

if ($back) {goto end;}	// just display for next user click; no new computer strategy
if ($hint) {goto end;}
$showx = array("", "x", "xx");
// --------------------------------------------------------------------------
// start applying different strategies in order to find the best "O" position

if ($step == 2) {goto lowstrat;}

if ($step == 1) {goto strat1;}

if ($step == 0) {goto end;}

// strategy #-0: (barsum=4)	// user wins with «xxxx»
if ($xmax != 4) {goto test_oooo;}
for ($i = 1; $i <= 76; $i++) 
{
	if ($barsum[$i] == 4)  
	{	
		$pos[$bar[$i][1]] = $pos[$bar[$i][2]] = $pos[$bar[$i][3]] = $pos[$bar[$i][4]] = 100;
		$winner = 1;
		$info = "<b>BRAVO</b>, du hast gewonnen in " . $step . " Z&uuml;gen gegen Level " . $level . "! &#x263A;";
		goto end;
	}
}

test_oooo:
// strategy #+0: (barsum=30)	// computer wins with «oooo»
if ($omax != 30) {goto test_xxx;}
for ($i = 1; $i <= 76; $i++) 
{	
	if ($barsum[$i] == 30)
	{
		if 	   ($pos[$bar[$i][1]] == 0) {$q = $bar[$i][1];}
		elseif ($pos[$bar[$i][2]] == 0) {$q = $bar[$i][2];}
		elseif ($pos[$bar[$i][3]] == 0) {$q = $bar[$i][3];}
		else   							{$q = $bar[$i][4];};
		
		$pos[$bar[$i][1]] = $pos[$bar[$i][2]] = $pos[$bar[$i][3]] = $pos[$bar[$i][4]] = 1000;
		$winner = 2;		
		$info = "Du hast leider verloren in " . $step . " Z&uuml;gen gegen Level " . $level . "! &#x2639;";
		$strat = "(ooo&#x25CF;) &#x2192; " . $xyz[$q];
		$histo[$step] = $q;
		goto end;
	}
}

test_xxx:
if ($xmax != 3 || $step < 3) {goto test_draw;}
if (($level == 1) && ($step > 4)) {goto test_draw;}
// strategy #-0: (3•)	// prevent user from winning at next step
for ($i = 1; $i <= 76; $i++) 
{	
	if ($barsum[$i] == 3) 
	{
		for ($j = 1; $j <= 4; $j++)
		{
			$q = $bar[$i][$j];
			if ($pos[$q] == 0)
			{
				$histo[$step] = $q;
				$z = $z . "o" . $q;
				$warn = "Sch&ouml;n! Haste dir gedacht?";
				$strat = "(xxx&#x25CF;) &#x2192; " . $xyz[$q];
				goto end;
			}
		}
	}
}

test_draw:
// test for a draw (1)
$good = $goodx = $goodo = $barx = 0;
for ($i = 1; $i <= 76; $i++) 
{	
	$s = $barsum[$i];
	
	if ($s < 4) {$goodx++; $barx = $i;}
	if (($s == 0) || ($s == 10) || ($s == 20) || ($s == 30)) {$goodo++;}
}

if (($goodx == 0) && ($goodo == 0))
{	
	$winner = 3;
	$info = "Das Spiel endet unentschieden in " .$step . " Z&uuml;gen gegen Level " . $level . "!";
	goto end;
}

if ($goodx == 0)
{
	$warn3 = "Du kannst jetzt h&ouml;chstens noch ein Unentschieden erreichen.";
}

if ($goodx == 1)
{
	$i = $barx;
	$warn3 = "Du hast noch eine letzte Gewinnchance mit " . 
		$xyz[$bar[$i][1]] . "&ndash;" . $xyz[$bar[$i][2]] . "&ndash;" . $xyz[$bar[$i][3]] . "&ndash;" . $xyz[$bar[$i][4]] . "!";
}

if ($hint) {goto end;}

strat4:
// count # of $xmax, $omax
$x = $o = $x1 = $o1 = $x2 = $o2 = 0;
for ($i = 1; $i <= 76; $i++)
{
	if ($barsum[$i] == $xmax) {$x++;}
	if ($barsum[$i] == $omax) {$o++;}
	if ($barsum[$i] == 1)	  {$x1++;}
	if ($barsum[$i] == 10)	  {$o1++;}
	if ($barsum[$i] == 2)	  {$x2++;}
	if ($barsum[$i] == 20)	  {$o2++;}
}

if ($level < 4) {goto lowstrat;}
if ($o2 < 2) {goto strat5;}

// strategy #+4: (20,20)	// look for a fork and produce two 30's
$a = 20;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		$n = 0;
		for ($i = $posbar[$q][0]; $i > 0; $i--)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				$n++;
				if ($n == 2)
				{						// i.e., 2 times bar.r = 20, so choose q as next position
					$histo[$step] = $q;
					$z = $z . "o" . $q;
					$warn  = "Aufgepasst!";
					$strat = "Strategie 4/" . $level . " &#x2704; (oo &#x25CF; oo) &#x2192; " . $xyz[$q];
					goto end;
				}
			}
		}
	}
}

strat5:
if ($level < 5) {goto lowstrat;}
if ($x2 < 2) {goto strat6;}

// strategy #-5: (2,2)	// destroy a user's fork
$a = 2;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		$n = 0;
		for ($i = $posbar[$q][0]; $i > 0; $i--)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				$n++;
				if ($n == 2)
				{						// i.e., 2 times bar.r = 20, so choose q as next position
					$histo[$step] = $q;
					$z = $z . "o" . $q;
					$warn  = "Noch nicht gut genug!";
					$strat = "Strategie 5/" . $level . " (xx &#x25CF; xx) &#x2192; " . $xyz[$q];
					goto end;
				}
			}
		}
	}
}

strat6:
if ($level < 6) {goto lowstrat;}
if ($step  < 5) {goto strat10;}
if ($o2 < 2 || $o1 < 1) {goto strat7;}

// strategy #+6: (20,10•,20)	// produce two forks simultaneously
/*
				pos q2  q0  q3  q1
				   -.---o---•---.-	bar b=10
					|			|
				bar b2=20		b1=20
										-> play q3!
*/
$a1 = 10; $a2 = 20; $q3 = $n = 0;
for ($b = 1; $b <= 76; $b++)
{
	if ($barsum[$b] == $a1)				 // barsum.b = "10" ?
	{
		$q1 = $q2 = $q3 = 0;
		for ($i = 4; $i > 0; $i--)
		{
			$q = $bar[$b][$i];
			if ($pos[$q] == 0)
			{
				for ($j = $posbar[$q][0]; $j > 0; $j--)	// any barsum = "20" thru q?
				{
					if ($barsum[$posbar[$q][$j]] == $a2) {$n++; break;}
				}		
				if ($j > 0)
				{
					if		($q1 == 0) {$q1 = $q;}
					elseif	($q2 == 0) {$q2 = $q;}
					else			   {$q3 = $q;}
				}
			}
		}
		if ($q3 > 0) {break;}
	}
}
if ($q3 == 0) {goto strat7;}

$histo[$step] = $q3;
$z = $z . "o" . $q3;
$strat = "Strategie 6/" . $level . " &#x2704;&#x2704; (oo&mdash;o&#x25CF;&mdash;oo) &#x2192; " . $xyz[$q3] . 
		 " (" . $xyz[$q1] . ", " . $xyz[$q2] . ")";
goto end;

strat7:
if ($level < 7) {goto lowstrat;}
if ($x2 < 2 || $x1 < 1) {goto strat8;}

// strategy #-7: (2,1•,2)	// prevent user from producing two forks simultaneously
/*
				pos q2  q0  q3  q1
				   -.---x---•---.-	bar b=1
					|			|
				bar b2=2  		b1=2
										-> play q3!
*/
$a1 = 1; $a2 = 2; $q3 = 0;
for ($b = 1; $b <= 76; $b++)
{
	if ($barsum[$b] == $a1)				 // barsum.r = "1" ?
	{
		$q1 = $q2 = $q3 = 0;
		for ($i = 4; $i > 0; $i--)
		{
			$q = $bar[$b][$i];
			if ($pos[$q] == 0)
			{
				for ($j = $posbar[$q][0]; $j > 0; $j--)	// any barsum = "2" thru q?
				{
					if ($barsum[$posbar[$q][$j]] == $a2) {break;}
				}		
				if ($j > 0)
				{
					if		($q1 == 0) {$q1 = $q;}
					elseif	($q2 == 0) {$q2 = $q;}
					else			   {$q3 = $q;}
				}
			}
		}
	}
	if ($q3 > 0) {break;}
}
if ($q3 == 0) {goto strat8;}

$histo[$step] = $q3;
$z = $z . "o" . $q3;
$strat = "Strategie 7/" . $level . " (xx&mdash;x&#x25CF;&mdash;xx) &#x2192; " . $xyz[$q3] . 
		 " (" . $xyz[$q1] . ", " . $xyz[$q2] . ")";		 
goto end;

strat8:
if ($level < 8) {goto lowstrat;}
if ($o1 < 2 || $o2 < 2) {goto strat9;}

// strategy #+8: (20,10 • 10,20)	// produce two forks simultaneously
/*
				   b1, b2 = 10
					\ /
					 • q
					/ \
				 q2/   \q1
			c2 ---.-   -.--- c1 = 20	(. = empty)
				 /		 \
								-> play q!
*/

$a1 = 10; $a2 = 20; $n = 0;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		$n = 0;						// first just count -10- bars thru q
		for ($i = $posbar[$q][0]; $i > 0; $i--)
		{
			$b = $posbar[$q][$i];
			if ($barsum[$b] == $a1) {$n++;}
			if ($n > 1) {break;}
		}
		if ($n < 2) {continue;}
									// now, we have at least two -10- bars thru q
		$n = $q1 = $q2 = $c1 = $c2 = 0;
		for ($i = $posbar[$q][0]; $i > 1; $i--)	// find two -10-20- bar chains thru q
		{
			$b = $posbar[$q][$i];
			if ($barsum[$b] == $a1)
			{
				for ($j = 4; $j > 0; $j--)
				{
					$r = $bar[$b][$j];
					if ($r == $q || $pos[$r] != 0) {continue;}
					
					for ($k = $posbar[$r][0]; $k > 0; $k--)	// find a -20- bar thru r on b
					{
						$s = $posbar[$r][$k];
						if ($barsum[$s] == $a2)
						{
							if ($q1 == 0)  {$q1 = $r; $c1 = $s; $n++; break;}
						elseif ($s != $c1) {$q2 = $r; $c2 = $s; $n++; break;}
							if ($n > 1) {break 4;}
						}
					}
				}
			}
		}
	}
	if ($n > 1) {break;}
}

if ($n < 2) {goto strat9;}
$histo[$step] = $q;
$z = $z . "o" . $q;
$strat = "Strategie 8/" . $level . " &#x2704;&#x2704; (oo&mdash;o &#x25CF; o&mdash;oo) &#x2192; " . $xyz[$q] . 
		 " (" . $xyz[$q1] . ", " . $xyz[$q2] . ")";
goto end;

strat9:
if ($level < 9) {goto lowstrat;}
if ($x1 < 2 || $x2 < 2) {goto strat10;}

// strategy #-9: (2,1•,1,2)	// prevent user from producing two forks simultaneously
/*
				   b1, b2 = 1
					\ /
					 • q
					/ \
				 q2/   \q1
			c2 ---.-   -.--- c1 = 2	(. = empty)
				 /		 \
								-> play q!
*/

$a1 = 1; $a2 = 2; $n = 0;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		$n = 0;						// first just count -1- bars thru q
		for ($i = $posbar[$q][0]; $i > 0; $i--)
		{
			$b = $posbar[$q][$i];
			if ($barsum[$b] == $a1) {$n++;}
			if ($n > 1) {break;}
		}
		if ($n < 2) {continue;}
									// now, we have at least two -1- bars thru q
		$n = $q1 = $q2 = $c1 = $c2 = 0;
		for ($i = $posbar[$q][0]; $i > 1; $i--)	// find two -1-2- bar chains thru q
		{
			$b = $posbar[$q][$i];
			if ($barsum[$b] == $a1)
			{
				for ($j = 4; $j > 0; $j--)
				{
					$r = $bar[$b][$j];
					if ($r == $q || $pos[$r] != 0) {continue;}
					
					for ($k = $posbar[$r][0]; $k > 0; $k--)	// find a -2- bar thru r on b
					{
						$s = $posbar[$r][$k];
						if ($barsum[$s] == $a2)
						{
							if ($q1 == 0)  {$q1 = $r; $c1 = $s; $n++; break;}
						elseif ($s != $c1) {$q2 = $r; $c2 = $s; $n++; break;}
							if ($n > 1) {break 4;}
						}
					}
				}
			}
		}
	}
	if ($n > 1) {break;}
}

if ($n < 2) {goto strat10;}
$histo[$step] = $q;
$z = $z . "o" . $q;

$strat = "Strategie 9/" . $level . " (xx&mdash;x &#x25CF; x&mdash;xx) &#x2192; " . $xyz[$q] . 
		 " (" . $xyz[$q1] . ", " . $xyz[$q2] . ")";
goto end;

strat10:
if ($level < 10) {goto lowstrat;}
if ($o2 < 2 || $o1 < 1) {goto lowstrat;}

// strategy #+10: (20,10,10•,10,20)	// prepare for two forks simultaneously
/*
			pos qq: q3  	q5  q1
				  --.---o---•---.--	bar bb=10	(•, . = empty)
					|			|
			  c2 ---.-		   -.--- bar c1=20
					|q4		  q2|
			bar b:  b2=10		b1=10
										-> play q5!
*/

$a1 = 10; $a2 = 20; $n = 0;

for ($bb = 1; $bb <= 76; $bb++)
{
	if ($barsum[$bb] == $a1)				 // barsum.bb = "10" ?
	{
		$q1 = $q2 = $q3 = $q4 = $q5 = $b1 = $b2 = $c1 = $c2 = $n = 0;
		$chain = array(array(0));			// remind -20- bars from every b
											// first index = ii, second index = -20- bar 
											// second index (0) = count
		for ($ii = 4; $ii > 0; $ii--)
		{
			$chain[$ii][0] = 0; $k = 0;
			$qq = $bar[$bb][$ii];
			if ($pos[$qq] != 0) {continue;}
			
			for ($jj = $posbar[$qq][0]; $jj > 0; $jj--)	// any barsum = "10" thru qq?
			{
				$b = $posbar[$qq][$jj];
				if ($barsum[$b] != $a1) {continue;}		// ignore non-10- bars
				
				for ($i = 4; $i > 0; $i--)
				{
					$q = $bar[$b][$i];
					if ($pos[$q] == 0)
					{
						for ($j = $posbar[$q][0]; $j > 0; $j--)	// any barsum = "20" thru q?
						{
							$m = $posbar[$q][$j];
							if ($barsum[$m] == $a2) {$n = $chain[$ii][0]++; $chain[$ii][$n] = $m;}
						}						
					}
				}
			}
		}
		$n2 = $n2 = 0;	// count b bars with 1 or at least 2 -20- bars (= $chain[$ii][0])
		
		for ($ii = 4; $ii > 0; $ii--)
		{
			if 	   ($chain[$ii][0] > 1)  {$n2++;}
			elseif ($chain[$ii][0] == 1) {$n1++;}
			elseif ($pos[$bar[$bb][$ii]] == 0) {$q5 = $bar[$bb][$ii];}
		}
		
		if ($q5 > 0) 	   {goto strat10_ok;}
		if ($n1 + $n2 < 2) {goto lowstrat;}
		// now determine q5
		if ($n2 == 3) 
		{
			if ($pos[$bar[$bb][1]] == 0) {$q5 = $bar[$bb][1];}
			else {$q5 = $bar[$bb][2];}
			goto strat10_ok;
		}
		elseif ($n2 == 2 || ($n2 == 1 && $n1 == 2)) 
		{
			for ($ii = 4; $ii > 0; $ii--)
			{
				if ($pos[$bar[$bb][$ii]] == 0 && $chain[$ii][0] < 2) {$q5 = $bar[$bb][$ii]; goto strat10_ok;}
			}
		}
		elseif ($n2 == 1 && $n1 == 1)
		{
			for ($ii = 4; $ii > 0; $ii--)
			{
				if ($pos[$bar[$bb][$ii]] == 0 && $chain[$ii][0] == 0) {$q5 = $bar[$bb][$ii]; goto strat10_ok;}
			}
		}
		else
		{
			$m1 = $m2 = $m3 = 0;
			for ($ii = 4; $ii > 0; $ii--)
			{
				if ($pos[$bar[$bb][$ii]] == 0 && $chain[$ii][0] == 1) 
				{
					if	   ($m1 == 0) {$m1 = $bar[$bb][$ii];}
					elseif ($m2 == 0) {$m2 = $bar[$bb][$ii];}
					else			  {$m3 = $bar[$bb][$ii];}
				}
			}
			if ($m1 == $m2) {$q5 = $m1;} else {$q5 = $m3;}
		}
	}
	if ($q5 > 0) {goto strat10_ok;}
}

strat10_ok:
$histo[$step] = $q5;
$z = $z . "o" . $q5;
$strat = "Strategie 10/" . $level . " (oo&mdash;o&mdash;o&#x25CF;&mdash;o&mdash;oo) &#x2192; " . $xyz[$q5];
goto end;

lowstrat:
if ($level < 3) {goto strat2;}
// strategy #+3a: (oo • xx) or (oo • x)		make ooo and simultaneously stop xx or x
$a = 20; $b = 2;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				for ($j = 1; $j <= $posbar[$q][0]; $j++)
				{
					if ($j == $i) {continue;};
					$s = $posbar[$q][$j]; $sx = $barsum[$s];
					if ($sx == $b)
					{						// i.e., bar.r = "20" and bar.s = "2", so choose pos q
						$histo[$step] = $q;
						$z = $z . "o" . $q;
						$strat = "Strategie 3/" . $level . " (oo&#x25CF; " .
								 $showx[$sx] . ") &#x2192; " . $xyz[$q];
						goto end;
					}
				}
			}
		}	
	}
}

$a = 20; $b = 2;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				for ($j = 1; $j <= $posbar[$q][0]; $j++)
				{
					if ($j == $i) {continue;};
					$s = $posbar[$q][$j]; $sx = $barsum[$s];
					if ($sx == $b)
					{						// i.e., bar.r = "20" and bar.s = "2", so choose pos q
						$histo[$step] = $q;
						$z = $z . "o" . $q;
						$strat = "Strategie 3/" . $level . " (oo&#x25CF; " .
								 $showx[$sx] . ") &#x2192; " . $xyz[$q];
						goto end;
					}
				}
			}
		}	
	}
}

$a = 10; $b = 2;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				for ($j = 1; $j <= $posbar[$q][0]; $j++)
				{
					if ($j == $i) {continue;};
					$s = $posbar[$q][$j]; $sx = $barsum[$s];
					if ($sx == $b)
					{						// i.e., bar.r = "20" and bar.s = "1", so choose pos q
						$histo[$step] = $q;
						$z = $z . "o" . $q;
						$strat = "Strategie 3/" . $level . " (o&#x25CF; " .
								 $showx[$sx] . ") &#x2192; " . $xyz[$q];
						goto end;
					}
				}
			}
		}	
	}
}

$a = 0; $b = 2;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				for ($j = 1; $j <= $posbar[$q][0]; $j++)
				{
					if ($j == $i) {continue;};
					$s = $posbar[$q][$j]; $sx = $barsum[$s];
					if ($sx == $b)
					{						// i.e., bar.r = "20" and bar.s = "2", so choose pos q
						$histo[$step] = $q;
						$z = $z . "o" . $q;
						$strat = "Strategie 3/" . $level . " (" . $showx[$sx] . "&#x25CF;" .
								 ") &#x2192; " . $xyz[$q];
						goto end;
					}
				}
			}
		}	
	}
}

$a = 10; $sx = 0;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				for ($j = 1; $j <= $posbar[$q][0]; $j++)
				{
					if ($j == $i) {continue;};
					$s = $posbar[$q][$j]; $sx = $barsum[$s];
					if ($sx == 1 || $sx == 2)
					{						// i.e., bar.r = "10" and bar.s = "1" or "2", so choose pos q
						$histo[$step] = $q;
						$z = $z . "o" . $q;
						$strat = "Strategie 3/" . $level . " (o&#x25CF; " .
								 $showx[$sx] . ") &#x2192; " . $xyz[$q];
						goto end;
					}
				}
			}
		}	
	}
}

strat2:
if ($level < 2) {goto strat1;}
// strategy #+2a: (oo•) or (o•)		make ooo without looking for x's
$a = 20;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)		// i.e., bar.r = "20", so choose pos q
			{
				$histo[$step] = $q;
				$z = $z . "o" . $q;
				$strat = "Strategie 2/" . $level . " (oo&#x25CF;) &#x2192; " . $xyz[$q];
				goto end;
			}
		}	
	}
};

$a = 10;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)		// i.e., bar.r = "10", so choose pos q
			{
				$histo[$step] = $q;
				$z = $z . "o" . $q;
				$strat = "Strategie 2/" . $level . " (o&#x25CF;) &#x2192; " . $xyz[$q];
				goto end;
			}
		}	
	}
};

strat1:
// strategy #1:	(random) -> o	(preferring priopos if still any free)
if ($step == 1 && $pos[49] == 1) {$i = 1;}
else 
{
	$n = FALSE;
	for ($i = 16; $i > 0; $i--)
	{
		if ($pos[$priopos[$i]] == 0) {$n = TRUE; break;}
	}
	if ($n) {$j1 = 1; $j2 = 16;} else {$j1 = 17; $j2 = 64;}

	$i = rand($j1, $j2);
	while ($pos[$priopos[$i]] != 0) {$i = rand($j1, $j2);}
	$i = $priopos[$i];
}
	$histo[$step] = $i;
	$z = $z . "o" . $i;
	$strat = "Strategie 1/" . $level . " &#x2192; " . $xyz[$i];

/*****************  e n d   o f   s t r a t e g y   s e a r c h  ****************/
end:

$q = $histo[$step];
if ($winner == 0) 
{
	$pos[$q] = 10;
	for ($i = $posbar[$q][0]; $i>0; $i--) {$barsum[$posbar[$q][$i]] += 10;}
}

if ($winner == 0 && $step > 2)
{
// show hint for next move
// strategy xxx•	// user will win at next move
$qn = 0;
for ($i = 1; $i <= 76; $i++) 
{	
	if ($barsum[$i] == 3) 
	{
		for ($j = 1; $j <= 4; $j++)
		{
			$q = $bar[$i][$j];
			if ($pos[$q] == 0)
			{
				$qn = $q;
				if ($warn != "" && $level != 1) {$warn  = "Kann leider nur einmal sperren...";}
				$warn3 = "xxx&#x25CF; &#x2192; " . $xyz[$qn];
				goto end1;
			}
		}
	}
}

if ($step > 3)
{
// strategy #4: (2,2) xx • xx	// user's fork
$a = 2;
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)
	{
		for ($i = 1; $i < $posbar[$q][0]; $i++)
		{
			$r = $posbar[$q][$i];
			if ($barsum[$r] == $a)
			{
				for ($j = $i + 1; $j <= $posbar[$q][0]; $j++)
				{
					$s = $posbar[$q][$j];
					if ($barsum[$s] == $a)
					{					// i.e., bar.r = bar.s = 2, so propose q as next position
						if ($warn != "" && $level > 3) {$warn  = "Kann nur eine Gabel blockieren!";}
						$warn3 = "&#x2702; " . $xyz[$q];
						goto end1;
					}
				}
			}
		}
	}
}

if ($step > 4)
{
// strategy #7: (2,1•,2)	// user may produce two forks simultaneously
for ($p = 1; $p <= 64; $p++)
{
	$q = $priopos[$p];
	if ($pos[$q] == 0)							 // pos.q free ?
	{
		for ($i = 1; $i <= $posbar[$q][0]; $i++) // i: for all bars on pos.q
		{
			$r = $posbar[$q][$i];				 // r: bar thru pos.q
			if ($barsum[$r] == 1)				 // barsum.r "1" ?
			{
				$q1 = $q2 = 0;					 // q1, q2: keep the two pos with barsum "2"
				for ($j = 1; $j <= 4; $j++)
				{
					$p1 = $bar[$r][$j];				// p1: any pos on bar.r
					if (($p1 != $q) && ($pos[$p1] == 0))
					{									// find any barsum "2" thru p1
						$c0 = $posbar[$p1][0];			// c0: # of bars thru p1
						for ($k = 1; $k <= $c0; $k++)	// any barsum.k "2" ?
						{
							if ($barsum[$posbar[$p1][$k]] == 2) 
							{
								if ($q1 == 0) {$q1 = $p1; break;}
								else 		  {$q2 = $p1; break 2;};
							}
						}
					};
				};		
				if ($q2 != 0)
				{
					$warn3 = "&#x2702;&#x2702; " . $xyz[$q] . " (" . $xyz[$q1] . ", " . $xyz[$q2] . ")";
					goto end1;
				};
			}
		}	
	}
}
}
}

end1:
;
}

// display list of moves
$i1 = min($step, 16); $col2 = ($step > 16);

$tic = "";	
for ($i = 1; $i <= $i1; $i++)
{	
	$tic .= '<tr><td id="r">' . $i . '.</td><td id="rx">&emsp;' . $xyz[$histx[$i]] . '&emsp;</td><td id="ro">'; 
	//if ($i < $step || $back) {$tic .= $xyz[$histo[$i]];}
	if ($i < $step || $winner !=1) {$tic .= $xyz[$histo[$i]];}

	if ($col2)
	{
		$j = $i + 16;
		$tic .=  '<td id="r">' . '&emsp;&emsp;' . $j . '.</td><td id="rx">&emsp;' . $xyz[$histx[$j]] . '&emsp;</td><td id="ro">';
		if ($j < $step || $winner == 0 || $winner == 2) {$tic .= $xyz[$histo[$j]];}
		$col2 = ($j < $step);
	}
}

$tic .= "</td></tr>";

if ($winner == 0 && $step > 2)	// possible warning/info?
{	
	for ($i = 1; $i <= 76; $i++) 
	{	
		if ($barsum[$i] == 3)
		{
			if 	   ($pos[$bar[$i][1]] == 0) {$q = $bar[$i][1];}
			elseif ($pos[$bar[$i][2]] == 0) {$q = $bar[$i][2];}
			elseif ($pos[$bar[$i][3]] == 0) {$q = $bar[$i][3];}
			else   							{$q = $bar[$i][4];}
			
			if ($warn2 != "") {$warn2 .= " / ";}
			$warn2 .= "Sehr gut!";
			break;		
		}
	}
	
	for ($i = 1; $i <= 76; $i++) 
	{	
		if ($barsum[$i] == 30)
		{
			if 	   ($pos[$bar[$i][1]] == 0) {$q = $bar[$i][1];}
			elseif ($pos[$bar[$i][2]] == 0) {$q = $bar[$i][2];}
			elseif ($pos[$bar[$i][3]] == 0) {$q = $bar[$i][3];}
			else   							{$q = $bar[$i][4];}
				
			if ($warn2 != "") {$warn2 .= " / ";}
			$warn2 .= "Aufpassen! (" . $xyz[$q] . ")";
			break;
				
		}
	}
		
	$a = 20;
	for ($q = 1; $q <= 64; $q++)
	{
		if ($pos[$q] == 0)
		{
			for ($i = 1; $i < $posbar[$q][0]; $i++)
			{
				$r = $posbar[$q][$i];
				if ($barsum[$r] == $a)
				{
					for ($j = $i + 1; $j <= $posbar[$q][0]; $j++)
					{
						$s = $posbar[$q][$j];
						if ($barsum[$s] == $a)
						{						// i.e., bar.r = bar.s = 20, so choose q as next position
							if ($warn2 != "") {$warn2 .= " / ";}
							$warn2 .= "Sei auf der Hut! (" . $xyz[$q] . ")";
							break 3;
						}
					}
				}
			}
		}
	}
}

/******************** f i n i s h ****************************/
finish:

// test for a draw (2)
$good = $goodx = $goodo = $barx = 0;
for ($i = 1; $i <= 76; $i++) 
{	
	$s = $barsum[$i];
	
	if ($s < 4) {$goodx++; $barx = $i;}
	if (($s == 0) || ($s == 10) || ($s == 20) || ($s == 30)) {$goodo++;}
};	

if ($goodx == 0)
{
	if ($goodo == 0)
	{	
		$winner = 3;
		$info = "Das Spiel endet unentschieden in " .$step . " Z&uuml;gen gegen Level " . $level . "!";
	}
	else {$warn3 = "Jetzt kannst du h&ouml;chstens noch ein Unentschieden erreichen.";}
}

if ($goodx == 1 && $winner == 0)
{
	$i = $barx;
	if ($bar[$i][1] < 10 && $bar[$i][2] < 10 && $bar[$i][3] < 10 && $bar[$i][4] < 10)	// programming test!
	{
		$warn3 = "Du hast noch eine letzte Gewinnchance mit " . 
		$xyz[$bar[$i][1]] . "&ndash;" . $xyz[$bar[$i][2]] . "&ndash;" . $xyz[$bar[$i][3]] . "&ndash;" . $xyz[$bar[$i][4]] . "!";
	}
}

// ---> hint: show all cells where a full row (xxxx or oooo) is still possible
if ($hint) 
{
	for ($i = 1; $i <= 76; $i++)
	{
		$barsum[$i] = $s = $pos[$bar[$i][1]] + $pos[$bar[$i][2]] + $pos[$bar[$i][3]] + $pos[$bar[$i][4]];
		if ($s > 0 && $s < 4)
		{
			for ($j = 1; $j <= 4; $j++)
			{
				$q = $bar[$i][$j];
				if ($pos[$q] == 0) {$poshintx[$q] = 2;}
			}
		}
		elseif (($s == 10) || ($s == 20) || ($s == 30))
		{
			for ($j = 1; $j <= 4; $j++)
			{
				$q = $bar[$i][$j];
				if ($pos[$q] == 0) {$poshinto[$q] = 20;}
			}
		}
	}
	
	for ($i = 1; $i <= 64; $i++)
	{
		if ($pos[$i] == 0) {$pos[$i] = ($poshintx[$i] + $poshinto[$i]);}
	}
}
if ($step > 0)
{
	if ($winner != 1 && $test <= "") {$pos[$histx[$step]] = -1;}	// bold X;
	if ($winner != 2 && $test <= "") {$pos[$histo[$step]] = -10;}	// bold O;
}
?>
<html>
<head>
	<meta name="© Copyright 2021" content="sfs-witikon.ch by SKI Sir Kurtchen Informatics" />
	<meta name="Autor" content="Jörg Zurkirchen" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Tic-Tac-Toe 4x4x4</title>
	<style type="text/css">
	table#top
	{
		width: 			100%;
		margin:			0;
		border: 		0;
		padding:		0;
		text-align:		left;
		vertical-align:	top;
		font-size:		15px;
	}

	td#leftL
	{
		width:			128px;
		margin:			0;
		border:			0;
		padding:		0;
		vertical-align:	top;
	}
	
	td#leftM
	{
		width:			104px;
		margin:			0;
		border:			0;
		padding:		0;
		vertical-align:	top;
	}
	
	td#leftS
	{
		width:			88px;
		margin:			0;
		border:			0;
		padding:		0;
		vertical-align:	top;
	}
	
	td#right
	{
		margin:			0 0 0 20px;
		border:			0;
		padding:		0;
		text-align:		20px;
		vertical-align:	top;
	}
	
	table#TTTL 
	{
		width: 			116px;
		/*bgcolor:		#000000;*/
		margin:			0;
		border: 		2px solid black;
		border-collapse: collapse;
		padding:		0;
		text-align:		center;
	}
	
	table#TTTM 
	{
		width: 			92px;
		/*bgcolor:		#000000;*/
		margin:			0;
		border: 		2px solid black;
		border-collapse: collapse;
		padding:		0;
		text-align:		center;
	}
	
	table#TTTS 
	{
		width: 			76px;
		/*bgcolor:		#000000;*/
		margin:			0;
		border: 		2px solid black;
		border-collapse: collapse;
		padding:		0;
		text-align:		center;
	}
	
	td#L	
	{
		height:			28px;
		width:			28px;
		margin:			0;
		border:			1px solid black;
		padding:		0;
		text-align:		center;
	}
	
	td#M	
	{
		height:			22px;
		width:			22px;
		margin:			0;
		border:			1px solid black;
		padding:		0;
		text-align:		center;
	}
	
	td#S	
	{
		height:			18px;
		width:			18px;
		margin:			0;
		border:			1px solid black;
		padding:		0;
		text-align:		center;
	}
	
	table#select-cell-size
	{
		width:			80px;
		margin:			5px 20px 0 20px;
		border: 		0;
		border-collapse: collapse;
		padding:		0;
		text-align:		center;
	}
	
	td#tdL
	{
		height:			28px;
		width:			28px;
		margin:			10px;
		border:			1px solid black;
		padding:		0;
		text-align:		center;
	}
	
	td#tdM
	{
		height:			22px;
		width:			22px;
		margin:			10px;
		border:			1px solid black;
		padding:		0;
		text-align:		center;
	}
	
	td#tdS
	{
		height:			18px;
		width:			18px;
		margin:			10px;
		border:			1px solid black;
		padding:		0;
		text-align:		center;
	}
	
	td#td0	
	{
		width: 			100%;
		margin:			0;
		border:			0;
		padding:		0;
		text-align:		left;
	}
	
	td#hint2	
	{
		background-color:	#ff66cc;
		bgcolor:			#ff66cc;
	}
	
	
	td#hint20	
	{
		background-color:	#6699ff;
		bgcolor:			#6699ff;
	}
	
	td#hint22	
	{
		background-color:	#cc00ff;
		bgcolor:			#cc00ff;
	}
	
	table#TTTL0
	{
		width: 			34px;
		margin:			10px;
		border: 		0 solid white;
		border-collapse: collapse;
		padding:		0;
		text-align:		center;
	}
	
	table#TTTM0
	{
		width: 			28px;
		margin:			10px;
		border: 		0 solid white;
		border-collapse: collapse;
		padding:		0;
		text-align:		center;
	}
	
	table#TTTS0
	{
		width: 			24px;
		border-color:	white;
		margin:			10px;
		border: 		0 solid white;
		border-collapse: collapse;
		padding:		0;
		text-align:		center;
	}
	
	#boxL 
	{
		background-color: white;
		width:			26px;
		height:			26px;
		margin:			0;
		border:			0;
		padding:		0;
		font-size:		14px;
		text-align:		center;
	}
	
	#boxM 
	{
		background-color: white;
		width:			20px;
		height:			20px;
		margin:			0;
		border:			0;
		padding:		0;
		font-size:		13px;
		text-align:		center;
	}
	#boxS 
	{
		background-color: white;
		width:			16px;
		height:			16px;
		margin:			0;
		border:			0;
		padding:		0;
		font-size:		11px;
		text-align:		center;
	}
	
	#bxL 
	{
		width:			26px;
		height:			26px;
		margin:			0px;
		border:			1px solid black;
		padding:		0;
		font-size:		14px;
		font-weight:	800;
		text-align:		center;
	}
	
	#bxM 
	{
		width: 			20px;
		height: 		20px;
		margin: 		0px;
		border: 		1px solid black;
		padding: 		0;
		font-size: 		13px;
		font-weight:	800;
		text-align: 	center;
	}
	
	#bxS 
	{
		width: 			16px;
		height: 		16px;
		margin: 		0px;
		border: 		1px solid black;
		padding: 		0;
		font-size: 		11px;
		font-weight:	800;
		text-align: 	center;
	}
	
	table#_0
	{
		margin: 		0;
		border: 		0;
		border-collapse: collapse;
		padding:		0;
	}
	
	#r
	{
		text-align:		right;
		font-size: 		13px;
	}
	
	#rx
	{
		text-align:		center;
		font-size: 		14px;
	}
	
	#ro
	{
		text-align:		left;
		font-size: 		14px;
	}
	
	#c
	{
		text-align:		center;
	}
	
	#red
	{
		color:			red;
		font-weight:	bold;
		font-size:		16px;
	}
	
	#blue
	{
		color:			blue;
		font-weight:	bold;
		font-size:		16px;
	}
	
	h2
	{
		margin:			0 0 0 0;
		align:			center;
	}
	
	body
	{
		font-family:	century gothic, arial;
		font-style:		sans-serif;
	}
	
	</style>
	
</head>
<body>
<form id="formL" action="TTT.php?size=L" method="post">
	<input type="hidden" id="size" value="L" />
</form>
<form id="formM" action="TTT.php?size=M" method="post">
	<input type="hidden" id="size" value="<?php echo $post_size; ?>" />
</form>
<form id="formS" action="TTT.php?size=S" method="post">
	<input type="hidden" id="size" value="<?php echo $post_size; ?>" />
</form>
<?php

	if ($size == "") {goto sizenull;}
	
	print('<table id="top">');
	printf('<tr><td id="left%s">', $size);		// left part (for 4 4-by-4 tables)
	//http://localhost/games/
	for ($i=1; $i<=64; $i++)
	{	
		if (($i % 16) == 1) {printf('<table id="TTT%s">', $size);}
		if (($i %  4) == 1) {print('<tr>');}
		
		if 	   ($pos[$i] == 1)
			{printf('<td id="%s">
				<img src="images/red_x.%s.png" alt="X" /></td>', $size, $size);}
		elseif ($pos[$i] == 10)
			{printf('<td id="%s">
				<img src="images/blue_o.%s.png" alt="O" /></td>', $size, $size);}
		elseif ($pos[$i] == 100)
			{printf('<td id="%s">
				<img src="images/red_x_yellow.%s.png" alt="[X]" /></td>', $size, $size);}
		elseif ($pos[$i] == 1000)
			{printf('<td id="%s">
				<img src="images/blue_o_yellow.%s.png" alt="[O]" /></td>', $size, $size);}
		elseif ($pos[$i] == -1)
			{printf('<td id="%s">
				<img src="images/red_x_bold.%s.png" alt="(X)" /></td>', $size, $size);}
		elseif ($pos[$i] == -10)
			{printf('<td id="%s">
				<img src="images/blue_o_bold.%s.png" alt="(O)" /></td>', $size, $size);}
		elseif ($pos[$i] == 2)
			{printf('<td id="%s"><input type="submit" name="box%s" value="" id="box%s" style="background-color:#ff7777"
					onclick="window.location.href=\'TTT.php?level=%s&size=%s&z=%sx%s\'"></td>', 
					$size, $i, $size, $level, $size, $z, $i);}
		elseif ($pos[$i] == 20)
			{printf('<td id="%s"><input type="submit" name="box%s" value="" id="box%s" style="background-color:#9999ff"
					onclick="window.location.href=\'TTT.php?level=%s&size=%s&z=%sx%s\'"></td>', 
					$size, $i, $size, $level, $size, $z, $i);}
		elseif ($pos[$i] == 22)
			{printf('<td id="%s"><input type="submit" name="box%s" value="" id="box%s" style="background-color:#ee99ff"
					onclick="window.location.href=\'TTT.php?level=%s&size=%s&z=%sx%s\'"></td>', 
					$size, $i, $size, $level, $size, $z, $i);}
		elseif ($winner == 0)
			{printf('<td id="%s"><input type="submit" name="box%s" value="" id="box%s"
					onclick="window.location.href=\'TTT.php?level=%s&size=%s&z=%sx%s\'"></td>', 
					$size, $i, $size, $level, $size, $z, $i);}
		else		{printf('<td id="%s"></td>', $size);}
		
		if (($i % 4)  == 0) {print('</tr>');}
		if (($i % 16) == 0) {print('</table><br />');}
	}
	
	print('</td><td id="right">');	// right part
	if ($step == 0 && $test < "1")	// show levels 1 thru 10 to choose
	{
		print('<h2 align="center">Tic-Tac-Toe</h2>');
		print('Ziel dieses Zweipersonenspiels ist es, im 4&times;4&times;4-W&uuml;rfel 
				<i>4&nbsp;Steine in einer Reihe</i>
				horizontal, vertikal oder diagonal als erster zu setzen.<br />');
		print('Dein Gegner ist der Computer; ihr setzt abwechslungsweise einen Stein.<br />');
		print('In einem Feld kann h&ouml;chstens ein Stein stehen.<br />');
		print('Ein gesetzter Stein kann nicht mehr verschoben werden, 
				aber zu Lernzwecken (oder falls du dich vertippt hast) 
				kannst du einen oder mehrere Z&uuml;ge zur&uuml;ck nehmen.<br />');
		print('Der Computer kann in 10 verschiedenen St&auml;rkeklassen spielen.<br />');
		
		print('<i>Oren Patashnik</i> hat 1980 bewiesen, dass der Erste immer gewinnen kann, 
				wenn er optimal spielt, also auch gegen den h&ouml;chsten Level.<p />');
		print('Auf jeden Fall startest du mit dem ersten Zug!<br />');
		print('Du spielst mit <span id="red">X</span>-, der Computer mit <span id="blue">O</span>-Steinen.<p />');
		
		printf('Zellengr&ouml;sse bei Bedarf &auml;ndern (an Bildschirmgr&ouml;sse anpassen),
				aktuell = %s:',	$size);
		print('<table id="select-cell-size"><tr>');
		print('<td id="boxS">');
		printf('<input type="submit" name="sizeS" value="S" id="bxS"
				onclick="window.location.href=\'TTT.php?size=S&level=%s&z=%s\'"></td>', $level, $z);
		print('</td><td id="boxM">');
		printf('<input type="submit" name="sizeM" value="M" id="bxM"
				onclick="window.location.href=\'TTT.php?size=M&level=%s&z=%s\'"></td>', $level, $z);
		print('</td><td id="boxL">');
		printf('<input type="submit" name="sizeL" value="L" id="bxL"
				onclick="window.location.href=\'TTT.php?size=L&level=%s&z=%s\'"></td>', $level, $z);
		print('</td></tr></table>');
		
		printf('<br />W&auml;hle Level (St&auml;rke des Programms), aktuell = %s:<br />', $level);
		print('<table id="_0"><tr>');

		for ($i = 1; $i <= 10; $i++)
		{
			printf('<td><input type="submit" name="level%s" value="%s"
					onclick="window.location.href=\'TTT.php?size=%s&level=%s&z=%s\'"></td>', 
					$i, $i, $size, $i, $z);
		}
		print('</tr></table><br />');
		print('und gleich anschliessend deinen ersten Zug (auf einer der 4 Ebenen im Tableau links).');
		print('<p style="text-align:center;"><b><i>Viel Erfolg!</i></b></p>');
		print('<p style="text-align:left; font-size:100%; margin:0em 0 0 1em; color:#0000ff;"><a href="https://www.sfs-witikon.ch/gehirntraining" title="sfs-witikon.ch/gehirntraining"><strong>weitere Spiele</strong></a></p>');
		print('<!-- - - - - - - - - - - - - - - - - - - - - - - - - - - - - -
				&copy; 2016, 2021 by sfs-witikon.ch / SKI Sir Kurtchen Informatics 
				- - - - - - - - - - - - - - - - - - - - - - - - - - - - - -->');
		
		//print('<p>' . dirname(__FILE__) . '</p>');
		//pathinfo(__FILE__, PATHINFO_FILENAME); <- PATHINFO_DIRNAME, PATHINFO_BASENAME, PATHINFO_EXTENSION or PATHINFO_FILENAME
		
		/****
		Here is the difference between basename(__FILE__, ".php") and basename($_SERVER['REQUEST_URI'], ".php").
		
		basename(__FILE__, ".php") shows the name of the file where this code is included - It means that if you include this code in header.php and current page is index.php, it will return header not index.
		
		basename($_SERVER["REQUEST_URI"], ".php") - If you use include this code in header.php and current page is index.php, it will return index not header.
		****/
	}
	else
	{
		print('<table id="_0"><tr><td> </td>');
		print('<td id="c"><img src="images/red_x.S.png" alt="X" /></td>');
		print('<td id="c"><img src="images/blue_o.S.png" alt="O" /></td>');
		
		if ($step > 16)
		{
			print('<td> </td><td id="c"><img src="images/red_x.S.png" alt="X" /></td>');
			print('<td id="c"><img src="images/blue_o.S.png" alt="O" /></td>');
		}
		
		printf('%s</table>', $tic);
	}
		
	print('</td></tr></table>');
	
	if ($step > 0 && $test < "1")
	{
		printf('<input type="submit" name="back" value="zur&uuml;ck"
					onclick="window.location.href=\'TTT.php?size=%s&level=%s&z=%s&back\'">', 
						$size, $level, $z);
		printf('<input type="submit" name="new" value="neu" 
					onclick="window.location.href=\'TTT.php?size=%s&level=%s\'">', 
						$size, $level);
		if ($winner == 0 && $step > 2 && !$hint)
		{
			printf('<input type="submit" name="hint" value="freie Reihen?"
					onclick="window.location.href=\'TTT.php?size=%s&level=%s&z=%s&hint\'">', 
						$size, $level, $z);
		}
		
		if ($winner >  0) {print('<br />' . $info);}
		if (!$back)
		{
			if ($warn  != "") {print('<br />' . $warn);}
			if ($strat != "") {print('<br />' . $strat);}
			if ($warn2 != "") {print('<br />' . $warn2);}
			if ($warn3 != "" && $winner == 0) {print('<br />' . $warn3);}
		}
	};
	
	goto sizeok;
	
sizenull:
;
?>

<script type="text/javascript">

 var viewportwidth;
 var viewportheight;
 var size;
 
 // the more standards compliant browsers (mozilla/netscape/opera/IE7) use window.innerWidth and window.innerHeight
  
 if (typeof window.innerWidth != 'undefined')
 {
      viewportwidth = window.innerWidth,
      viewportheight = window.innerHeight
 }
  
// IE6 in standards compliant mode (i.e. with a valid doctype as the first line in the document)
 
 else if (typeof document.documentElement != 'undefined'
     && typeof document.documentElement.clientWidth !=
     'undefined' && document.documentElement.clientWidth != 0)
 {
       viewportwidth = document.documentElement.clientWidth,
       viewportheight = document.documentElement.clientHeight
 }
  
 // older versions of IE
  
 else
 {
       viewportwidth = document.getElementsByTagName('body')[0].clientWidth,
       viewportheight = document.getElementsByTagName('body')[0].clientHeight
 }
//document.write('<p>Your viewport width is '+viewportwidth+'&times;'+viewportheight+'</p>');

if 		(viewportheight > 619) {size = "L"; document.getElementById("formL").submit();}
else if (viewportheight > 555) {size = "M"; document.getElementById("formM").submit();}
else 						   {size = "S"; document.getElementById("formS").submit();}

</script>

<?php
sizeok:
	;
?>
</body>
</html>