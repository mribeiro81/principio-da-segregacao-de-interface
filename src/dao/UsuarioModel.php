<?php

namespace src\dao;
use src\BD;
use src\componentes\Log;
use src\componentes\Notificacao;
use src\interfaces\ICadastro;
use src\interfaces\INotificacao;
use src\interfaces\ILog;

class UsuarioModel extends BD implements ICadastro, INotificacao, ILog{
    
    public function salvar(){
        // Implementação do método salvar
    }

    public function registrarLog(Log $log){
        // Implementação do método registrarLog
    }

    public function enviarNotificacao(Notificacao $notificacao){
        // Implementação do método enviarNotificacao
    }

}