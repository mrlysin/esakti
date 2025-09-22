<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorModel extends Model
{
    // echo ' - ' . useragent('platform');
    // echo ' - ' . useragent('agent');
    // echo ' - ' . useragent('referrer');
    // echo ' - ' . useragent('all');

    //visitor

    function addVisitor()
    {
        $url = 'addVisitor';
        $data = [
            "ip" => thisIP(),
            "platform" => useragent('platform'),
            "platformdetail" => useragent('all'),
            "agent" => useragent('agent'),
            "referrer" => useragent('referrer')
        ];
        return $this->_getData($url, $data, 'POST');
    }

    function siteVisitor()
    {
        $url = 'siteVisitor';
        $data = ['date' => date('Y-m-d')];
        return $this->_getData($url, $data, 'POST');
    }



    //end visitor

    //viewer kontent
    function ViewerKonten($id, $name)
    {
        $url = 'kontenViewer';
        $data = [
            "id" => $id,
            "name" => $name,
            "date" => date('Y-m-d')
        ];
        return $this->_getData($url, $data, 'POST');
    }

    function addPageViewer($id, $name)
    {
        $url = 'addPageViewer';
        $data = [
            "ip" => thisIP(),
            "platform" => useragent('platform'),
            "platformdetail" => useragent('all'),
            "agent" => useragent('agent'),
            "referrer" => useragent('referrer'),
            "id" => $id,
            "name" => $name
        ];
        return $this->_getData($url, $data, 'POST');
    }

    function addUserLog($id)
    {
        $url = 'userlog';
        $data = [
            "ip" => thisIP(),
            "iduser" => session('id'),
            "url" => current_url(),
            "username" => session('username'),
            "platform" => useragent('platform'),
            "platformdetail" => useragent('all'),
            "agent" => useragent('agent'),
            "referrer" => useragent('referrer'),
            "dataid" => $id,
        ];
        return $this->_getData($url, $data, 'POST');
    }

    //end viewer website

    private function _getData($url, $data, $method)
    {
        $curl = service('curlrequest');
        $url = "http://dashboard-srikandi.kendalkab.go.id/viewercounter/" . $url;
        // $url = "http://demo.viewercounter.com/" . $url;
        // $url = "https://ezgez.com/revenue/statistik/" . $url;
        $posts_data = $curl->request($method, $url, [
            "headers" => [
                "Accept" => "application/json"
            ],
            "form_params" => $data
        ]);
        return json_decode($posts_data->getBody());
    }
}
