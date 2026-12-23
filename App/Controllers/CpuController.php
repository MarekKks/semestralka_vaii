<?php

namespace App\Controllers;

use App\Models\Cpu;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class CpuController extends BaseController {

    public function index(Request $request): Response {
        return $this->html(['cpus' => Cpu::getAll()]);
    }

    public function add(Request $request): Response {
        return $this->html(['cpu' => new Cpu()]);
    }

    public function edit(Request $request): Response {
        return $this->html(['cpu' => $this->findCpu($request)]);
    }

    public function save(Request $request): Response {
        $cpu = (int)$request->value('id') > 0 ? $this->findCpu($request) : new Cpu();
        $cpu->setFromRequest($request);
        $cpu->save();

        return $this->redirect($this->url('cpu.index'));
    }

    private function findCpu(Request $request): Cpu {
        $cpu = Cpu::getOne((int)$request->value('id'));
        if ($cpu === null) {
            throw new HttpException(404, 'Procesor neexistuje.');
        }
        return $cpu;
    }

}


?>