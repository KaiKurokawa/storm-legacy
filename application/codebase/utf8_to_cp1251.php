<?php
function utf8_to_cp1251($s) {
    $tbl = $GLOBALS['unicode_to_cp1251_tbl'];
    $uc = 0;
    $bits = 0;
    $r = "";
    for($i = 0, $l = strlen($s); $i < $l; $i++) {
	$c = $s{$i};
	$b = ord($c);
	if($b & 0x80) {
	    if($b & 0x40) {
		if($b & 0x20) {
		    $uc = ($b & 0x0F) << 12;
		    $bits = 12;
		}
		else {
		    $uc = ($b & 0x1F) << 6;
		    $bits = 6;
		}
	    }
	    else {
		$bits -= 6;
		if($bits) {
		    $uc |= ($b & 0x3F) << $bits;
		}
		else {
		    $uc |= $b & 0x3F;
		    if($cc = @$tbl[$uc]) {
			$r .= $cc;
		    }
		    else {
			$r .= '?';
		    }
		}
	    }
	}
	else {
	    $r .= $c;
	}
    }
    return $r;
}
?>
