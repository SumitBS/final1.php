<?php 
class a 
{
    private $message = "hello hello";
    final function display()
    {
        echo $this->message;
    }
}
class b extends a
{
/*    function display()
    {
        echo "hello";                     //show error because final method cannot be overridden
    }
}*/
}
?>