<?php
class bookview
{
    var $id;
    var $title;
    var $price;
    var $page;
    
function about_me()

function header()
{
    $this->page= "<html><head><title>";
    $this->page= "宣告類別建立物件</title>";
    $this->page= "</head><body>";

}
private function boolinfo() 
{
    $this->page= "書號: $this->id<br/>";
    $this->page= "書名: $this->title<br/>";
    $this->page= "書價: $this->price<br/>";
}
function footer()
{
    $this->page= "<>/body></html>";
    
}
}
function getpage()
{

}

?>