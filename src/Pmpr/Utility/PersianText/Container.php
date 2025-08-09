<?php
/*   _______________________________________
    |  Obfuscated by PMPR - Php Obfuscator  |
    |             689744468115d             |
    |_______________________________________|
*/
 namespace Pmpr\Utility\PersianText; use Pmpr\Common\Foundation\Container\LightContainer; abstract class Container extends LightContainer { public function cmkuegqemoiuqaei(string $wkcwykowmmmwioqs, string $yucgcsieomwqgwws = 'dat') : string { $qqaosycmgicuwwga = $this->caokeucsksukesyo()->cqusmgskowmesgcg()->eemiwoykwuoaemuk($this); return "{$qqaosycmgicuwwga}/asset/data/{$wkcwykowmmmwioqs}.{$yucgcsieomwqgwws}"; } public function aqwsamecowekokys(string $wkcwykowmmmwioqs) : array { $kgcswwyywoscuqqs = []; $esaqeawoigqgagum = $this->cmkuegqemoiuqaei($wkcwykowmmmwioqs); if ($this->caokeucsksukesyo()->iuekyyeesukysksy()->kcciqwskewsuaemk()->exists($esaqeawoigqgagum)) { $kgcswwyywoscuqqs = file($esaqeawoigqgagum, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES); $kgcswwyywoscuqqs = array_map('trim', $kgcswwyywoscuqqs); } return $kgcswwyywoscuqqs; } }
