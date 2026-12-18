<style>
    .szachownica {
        height: 300px;
        width: 300px;

    }
    table td {
        border: 1px solid green;
        border-collapse: collapse;       
    }

    .czarne {
        background-color: black;
    }
</style>

<?php

function szachownica() {
    echo '<table class="szachownica">';
    for ($i=0; $i < 8; $i++) { 
        echo "<tr>";
        for ($j=0; $j < 8; $j++) { 
            if (($i + $j) % 2 == 1) 
                echo '<td class="czarne"></td>';
            else
                echo '<td></td>';
        }
        echo "</tr>";
    }
    echo '</table>';
}

szachownica();