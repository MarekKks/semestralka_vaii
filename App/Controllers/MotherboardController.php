<?php

namespace App\Controllers;

use App\Models\Motherboard;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class MotherboardController extends BaseController {

    public function index(Request $request): Response {
        return $this->html(['motherboards' => Motherboard::getAll()]);
    }

    public function add(Request $request): Response {
        return $this->html(['motherboard' => new Motherboard()]);
    }

    public function edit(Request $request): Response {
        return $this->html(['motherboard' => $this->findMotherboard($request)]);
    }

    public function save(Request $request): Response {
        $motherboard = (int)$request->value('id') > 0 ? $this->findMotherboard($request) : new Motherboard();
        $motherboard->setFromRequest($request);
        $motherboard->save();

        return $this->redirect($this->url('motherboard.index'));
    }

    private function findMotherboard(Request $request): Motherboard {
        $motherboard = Motherboard::getOne((int)$request->value('id'));
        if ($motherboard === null) {
            throw new HttpException(404, 'Matičná doska neexistuje.');
        }
        return $motherboard;
    }

}


?>