<?php
declare(strict_types=1);

/** Escapa texto para inserção segura em HTML. */
function e(string|int|float|null $value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/** Limpa texto removendo marcação HTML e espaços excedentes. */
function limparTexto(string $value, int $limite = 160): string { $value = trim(strip_tags($value)); if (function_exists('mb_substr')) return mb_substr($value, 0, max(0, $limite), 'UTF-8'); $chars = preg_split('//u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: []; return implode('', array_slice($chars, 0, max(0, $limite))); }

/** Valida um endereço de e-mail. */
function emailValido(string $email): bool { return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false; }

/** Formata data para padrão brasileiro. */
function dataBrasileira(?string $date): string { if (!$date) return '—'; $time = strtotime($date); return $time ? date('d/m/Y', $time) : '—'; }

/** Formata horário de 24 horas. */
function horarioAtual(): string { return date('H:i'); }

/** Limita números inteiros a uma faixa segura. */
function limitarInteiro(mixed $value, int $min = 0, int $max = 9999): int { $number = filter_var($value, FILTER_VALIDATE_INT); return max($min, min($max, $number === false ? $min : $number)); }

/** Normaliza identificadores de página permitidos. */
function paginaPermitida(?string $page): string { $allowed = ['inicio','dashboard','fila','alunos','responsaveis','recepcoes','historico','relatorios']; return in_array($page, $allowed, true) ? (string)$page : 'inicio'; }

/** Traduz os códigos de status para rótulos da interface. */
function rotuloStatus(string $status): string { return ['aguardando'=>'Aguardando','chegando'=>'Chegando','encontro'=>'Em encontro','saida'=>'Saída'][$status] ?? 'Indefinido'; }

/** Retorna iniciais de um nome. */
function iniciais(string $name): string { $parts = preg_split('/\s+/u', trim($name)) ?: []; $first = $parts[0] ?? ''; $last = count($parts) > 1 ? end($parts) : ''; $a = function_exists('mb_substr') ? mb_substr($first,0,1,'UTF-8') : (preg_split('//u',$first,-1,PREG_SPLIT_NO_EMPTY)[0] ?? ''); $b = function_exists('mb_substr') ? mb_substr((string)$last,0,1,'UTF-8') : (preg_split('//u',(string)$last,-1,PREG_SPLIT_NO_EMPTY)[0] ?? ''); return function_exists('mb_strtoupper') ? mb_strtoupper($a.$b,'UTF-8') : strtoupper($a.$b); }

/** Converte o modo de retirada em texto legível. */
function rotuloModo(string $mode): string { return ['carro'=>'Carro','pe'=>'A pé','sem_retirada'=>'Sem retirada'][$mode] ?? 'Não informado'; }

/** Busca um aluno na fila pelo identificador. */
function localizarItem(array $items, string $id): ?array { foreach ($items as $item) { if ((string)($item['id'] ?? '') === $id) return $item; } return null; }

/** Gera atributos de seleção em filtros. */
function selecionado(string $actual, string $expected): string { return $actual === $expected ? ' selected' : ''; }
