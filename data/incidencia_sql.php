<?php
function incidenciaRegistroIdExpression(): string
{
    return "COALESCE(
        i.registro_id,
        (SELECT r2.ID
         FROM REGISTRO r2
         WHERE r2.cedula = i.cedula
         ORDER BY r2.fecha_creacion DESC, r2.ID DESC
         LIMIT 1)
    )";
}