<?php

namespace App\Libraries;

use App\Models\VisitorModel;

class Visitor
{
    // visitor website
    public function CounterVisitor()
    {
        $konf = new VisitorModel();
        $konf->addVisitor();
    }

    // viewer konten
    public function siteVisitor()
    {
        $visitor = new VisitorModel();
        $sitevisitor = $visitor->siteVisitor();
        return $sitevisitor;
    }
}
