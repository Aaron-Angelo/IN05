<?php
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function pct($n){ return number_format((float)$n,2).'%'; }
