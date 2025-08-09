<?php
/*   _______________________________________
    |  Obfuscated by PMPR - Php Obfuscator  |
    |             689744468115d             |
    |_______________________________________|
*/
 namespace Pmpr\Utility\PersianText; class StopwordRemover extends Container { protected array $stopwords = []; public function ikcgmcycisiccyuc() { $this->stopwords = $this->aqwsamecowekokys('stopwords'); } public function eokugoyesgcsqage() : array { return $this->stopwords; } public function yuymkuycuoyucucu(string $cmwygeyygwqaemaq, bool $ckyskywmqeusaecg = true) : string { $wgqgsuoqkcgaugmc = WordTokenizer::symcgieuakksimmu()->tokenize($cmwygeyygwqaemaq); $mqewickakscuuwqq = array_diff($wgqgsuoqkcgaugmc, $this->eokugoyesgcsqage()); $mimueacucgouggok = implode(' ', $mqewickakscuuwqq); if ($mimueacucgouggok && $ckyskywmqeusaecg) { $ymkqyawksmqcgsei = explode(' ', $mimueacucgouggok); if (count($ymkqyawksmqcgsei) < 2) { $mimueacucgouggok = null; } } if ($mimueacucgouggok) { $cmwygeyygwqaemaq = $mimueacucgouggok; } return $cmwygeyygwqaemaq; } }
