<?php
    function checkInput($data)
    {
        $data = trim(stripslashes(htmlspecialchars($data)));
        return $data;
    }