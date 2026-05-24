<?php
$cards = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'QUEEN', 'KING', 'ACE'];
$suits = ['CLUBS', 'DIAMONDS', 'HEARTS', 'SPADES'];

// Card values for comparison
$values = [
    '2' => 2, '3' => 3, '4' => 4, '5' => 5,
    '6' => 6, '7' => 7, '8' => 8, '9' => 9,
    '10' => 10, 'J' => 11, 'QUEEN' => 12,
    'KING' => 13, 'ACE' => 14
];

// Player 1
$p1_card = $cards[array_rand($cards)];
$p1_suit = $suits[array_rand($suits)];

// Player 2
$p2_card = $cards[array_rand($cards)];
$p2_suit = $suits[array_rand($suits)];

// Show cards
echo "Player 1: $p1_card $p1_suit\n";
echo "Player 2: $p2_card $p2_suit\n";

// Game TIme (Run in Terminal)
if ($values[$p1_card] > $values[$p2_card]) {
    echo "Player 1 wins!";
} elseif ($values[$p1_card] < $values[$p2_card]) {
    echo "Player 2 wins!";
} else {
    echo "It's a tie!";
}

?>