<?php
class continent{
    public $nameContinent;

    public function __construct($continent){
        $this->nameContinent = $continent;
    }
}

class country extends continent{
    public $nameCountry;



    public function __construct($Country, $continent){

        parent:: __construct($continent);
        $this->nameCountry = $Country;

    }
}


class region extends country{
    public $nameregion;


    public function __construct($continent,$Country, $region){

        parent:: __construct ($Country, $continent);

        $this->nameregion = $region;
        
    }
}





class province extends region{
    public $nameProvince;


    public function __construct($continent,$Country, $region, $Province){

        parent::  __construct($continent,$Country, $region,);

        $this->nameProvince = $Province;

    }
}



class city extends province{
    public $nameCity;


    public function __construct($continent,$Country, $region, $Province, $City){

        parent::__construct($continent,$Country, $region, $Province);

        $this->nameCity = $City;

    }
}


class street extends city{
    public $nameStreet;


    public function __construct($continent,$Country, $region, $Province, $City, $street)
    {
        parent:: __construct($continent,$Country, $region, $Province, $City);
        $this->nameStreet = $street;

        
    }

    public function getMyCurrentLocation(){
        echo " mi trovo in $this->nameContinent, $this->nameCountry, $this->nameregion, $this->nameProvince, $this->nameCity, $this->nameStreet \n";

    }
}

$Mylocation = new street('Africa', 'congo', 'maluku', 'kinshasa', 'limete','via geometre' );

$Mylocation->getMyCurrentLocation()













?>