<!DOCTUPE html>
<html>
    <body>
        <?php 
        class Fruit{
            public $name;
            public $color;

            function __construct($name, $color){
                $this->name = $name;
                $this->color = $color;
            }

            function get_details(){
                echo $this->name . " is " . $this->color ;
            }
        }

        $apple = new Fruit("Apple", "Red");
        $apple->get_details();
        ?>
    </body>
</html>