<?php
declare(strict_types=1);

/** Configurações centrais do Fluxus. */
date_default_timezone_set('America/Sao_Paulo');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('fluxus_session');
    session_start();
}

const APP_NAME = 'Fluxus';
const INSTITUTION_NAME = 'Colégio São Paulo';
const APP_VERSION = '1.0.0-PHP';
const APP_TIMEZONE = 'America/Sao_Paulo';

if (!isset($_SESSION['fluxus_initialized'])) {
    $_SESSION['fluxus_initialized'] = true;
    $_SESSION['fluxus_queue'] = [
        ['id'=>'1','studentName'=>'João Silva','grade'=>'5º A','guardianName'=>'Maria Silva','mode'=>'carro','reception'=>'Recepção Principal','noticeTime'=>'17:12','waitMinutes'=>8,'status'=>'chegando','priority'=>'normal','avatar'=>'JS'],
        ['id'=>'2','studentName'=>'Pedro Santos','grade'=>'7º A','guardianName'=>'Roberto Santos','mode'=>'pe','reception'=>'Recepção Principal','noticeTime'=>'17:09','waitMinutes'=>11,'status'=>'encontro','priority'=>'normal','avatar'=>'PS'],
        ['id'=>'3','studentName'=>'Sofia Almeida','grade'=>'4º A','guardianName'=>'Marcelo Almeida','mode'=>'carro','reception'=>'Recepção Secundária','noticeTime'=>'17:15','waitMinutes'=>5,'status'=>'chegando','priority'=>'normal','avatar'=>'SA'],
        ['id'=>'4','studentName'=>'Isabela Rocha','grade'=>'1º A','guardianName'=>'André Rocha','mode'=>'carro','reception'=>'Recepção Lateral','noticeTime'=>'17:09','waitMinutes'=>11,'status'=>'chegando','priority'=>'alta','avatar'=>'IR'],
        ['id'=>'5','studentName'=>'Lucas Ferreira','grade'=>'6º B','guardianName'=>'Beatriz Ferreira','mode'=>'pe','reception'=>'Recepção Principal','noticeTime'=>'—','waitMinutes'=>0,'status'=>'aguardando','priority'=>'normal','avatar'=>'LF'],
        ['id'=>'6','studentName'=>'Ana Costa','grade'=>'3º B','guardianName'=>'—','mode'=>'sem_retirada','reception'=>'Recepção Secundária','noticeTime'=>'—','waitMinutes'=>0,'status'=>'aguardando','priority'=>'normal','avatar'=>'AC'],
        ['id'=>'7','studentName'=>'Gabriel Lima','grade'=>'8º A','guardianName'=>'—','mode'=>'pe','reception'=>'Recepção Principal','noticeTime'=>'—','waitMinutes'=>0,'status'=>'aguardando','priority'=>'normal','avatar'=>'GL'],
    ];
}
