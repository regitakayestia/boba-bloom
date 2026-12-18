<?php
declare(strict_types=1);
function getDatabaseConnection(): PDO {
  $url=getenv('DATABASE_URL');
  if(!$url) throw new RuntimeException('DATABASE_URL belum diatur.');
  $parts=parse_url($url);
  if($parts===false || empty($parts['host']) || empty($parts['user']) || empty($parts['path'])) throw new RuntimeException('DATABASE_URL tidak valid.');
  parse_str($parts['query']??'', $query);
  $dsn=sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',$parts['host'],$parts['port']??5432,ltrim($parts['path'],'/'),$query['sslmode']??'require');
  return new PDO($dsn,rawurldecode($parts['user']),rawurldecode($parts['pass']??''),[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_TIMEOUT=>8
  ]);
}
