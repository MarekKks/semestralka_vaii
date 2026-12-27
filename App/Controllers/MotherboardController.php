<?php

namespace App\Controllers;

use App\Models\MemoryType;
use App\Models\Motherboard;
use App\Models\Socket;
use App\Models\Manufacturer;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class MotherboardController extends BaseController {

    public function index(Request $request): Response {
        return $this->html([
            'motherboards' => Motherboard::getAll(),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
        ]);
    }

    public function add(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'motherboard' => new Motherboard(),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function edit(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'motherboard' => $this->findMotherboard($request),
            'sockets' => Socket::getAll(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function save(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
            $motherboard = (int)$request->value('id') > 0 ? $this->findMotherboard($request) : new Motherboard();
            $motherboard->setFromRequest($request);
            $motherboard->save();
            return $this->redirect($this->url('motherboard.index'));
        }
        return $this->redirect($this->url('home.index'));
    }

       public function delete(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
            $motherboard = $this->findMotherboard($request);
            $motherboard->delete();
            return $this->redirect($this->url('motherboard.index'));
        }

        return $this->redirect($this->url('home.index'));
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
