<?php

declare(strict_types=1);

class IsbnVerifier
{
    public function isValid(string $isbn): bool
    {
        if(preg_match('/[^0-9X-]/', $isbn)){
            return false;
        }
        $numbers = str_split(preg_replace('/[^0-9X]/', '', $isbn));
        if(count($numbers) !== 10 || (preg_match('/[X]/',$isbn) && $numbers[9] != 'X')){
            return false;
        }
        $numbers_sum = 0;
        foreach ($numbers as $key => $value) {
            if($key === 9 && $value === 'X'){
                $numbers_sum += (1 * 10);
            }else{
                $numbers_sum += (10 - $key) * $value;
            }
        }
        return ($numbers_sum % 11) === 0 ? true : false;
    }
}
