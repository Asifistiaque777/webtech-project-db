<?php
function safe($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

function orderCode($id)
{
    return "ORD-" . (1000 + $id);
}

function statusClass($status)
{
    if ($status == "Delivered") return "success";
    if ($status == "Picked Up") return "purple";
    if ($status == "Accepted") return "info";
    return "warning";
}
