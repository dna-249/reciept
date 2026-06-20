<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use NumberFormatter;

class Receipt extends Model
{
    protected $fillable = [
        'receipt_no', 
        'receipt_date', 
        'received_from', 
        'amount_naira', 
        'amount_kobo', 
        'payment_for'
    ];

    // Helper to convert Naira to Words
    public function getSumInWordsAttribute()
{
    $number = $this->amount_naira;
    
    // Simple array-based converter
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary  = [
        0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten',
        11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen',
        20 => 'twenty', 30 => 'thirty', 40 => 'forty', 50 => 'fifty', 60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety',
        100 => 'hundred', 1000 => 'thousand', 1000000 => 'million'
    ];

    if (!is_numeric($number)) return false;
    
    $string = $dictionary[0];
    if ($number > 0) {
        $n = (int)$number;
        $parts = [];
        if ($n >= 1000000) {
            $parts[] = $this->getSumInWordsAttribute_helper(floor($n / 1000000)) . " million";
            $n %= 1000000;
        }
        if ($n >= 1000) {
            $parts[] = $this->getSumInWordsAttribute_helper(floor($n / 1000)) . " thousand";
            $n %= 1000;
        }
        if ($n > 0) {
            $parts[] = $this->getSumInWordsAttribute_helper($n);
        }
        $string = implode(', ', $parts);
    }

    $koboPart = ($this->amount_kobo > 0) ? " and " . $this->getSumInWordsAttribute_helper($this->amount_kobo) . " Kobo" : "";

    return ucfirst($string) . " Naira" . $koboPart . " Only";
}

// Small helper for the manual logic
private function getSumInWordsAttribute_helper($number) {
    $dictionary  = [0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten', 11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen', 20 => 'twenty', 30 => 'thirty', 40 => 'forty', 50 => 'fifty', 60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety', 100 => 'hundred'];
    if ($number < 21) return $dictionary[$number];
    if ($number < 100) {
        $tens = ((int)($number / 10)) * 10;
        $units = $number % 10;
        return $dictionary[$tens] . ($units ? '-' . $dictionary[$units] : '');
    }
    $hundreds = (int)($number / 100);
    $remainder = $number % 100;
    return $dictionary[$hundreds] . ' hundred' . ($remainder ? ' and ' . $this->getSumInWordsAttribute_helper($remainder) : '');
}
}