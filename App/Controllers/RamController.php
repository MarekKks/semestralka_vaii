<?php

namespace App\Controllers;

use App\Models\Ram;
use App\Models\MemoryType;
use App\Models\Manufacturer;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class RamController extends BaseController {

    public function index(Request $request): Response {
        return $this->html([
            'rams' => Ram::getAll(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
    }

    public function add(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'ram' => new Ram(),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function edit(Request $request): Response {
        if ($this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
        return $this->html([
            'ram' => $this->findRam($request),
            'manufacturers' => Manufacturer::getAll(),
            'memoryTypes' => MemoryType::getAll()
            ]);
        }
        return $this->redirect($this->url('home.index'));
    }

    public function save(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
            $ram = (int)$request->value('id') > 0 ? $this->findRam($request) : new Ram();
            $ram->setFromRequest($request);
            $ram->save();
            return $this->redirect($this->url('ram.index'));
        }
        return $this->redirect($this->url('home.index'));
    }

       public function delete(Request $request): Response {
        if ($request->isPost() && $this->user->isLoggedIn() && $this->user->getRole() == 'admin') {
            $ram = $this->findRam($request);
            $ram->delete();
            return $this->redirect($this->url('ram.index'));
        }

        return $this->redirect($this->url('home.index'));
    }

    private function findRam(Request $request): Ram {
        $ram = Ram::getOne((int)$request->value('id'));
        if ($ram === null) {
            throw new HttpException(404, 'Matičná doska neexistuje.');
        }
        return $ram;
    }

}


?>