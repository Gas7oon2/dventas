<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251215015738 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE balance_caja (id INT AUTO_INCREMENT NOT NULL, total_ventas NUMERIC(10, 2) NOT NULL, total_productos NUMERIC(10, 2) NOT NULL, total_servicios NUMERIC(10, 2) NOT NULL, total_efectivo NUMERIC(10, 2) NOT NULL, total_transferencia NUMERIC(10, 2) NOT NULL, total_tarjeta NUMERIC(10, 2) NOT NULL, total_gastos NUMERIC(10, 2) NOT NULL, saldo_inicial NUMERIC(10, 2) NOT NULL, saldo_final_calculado NUMERIC(10, 2) NOT NULL, diferencia NUMERIC(10, 2) NOT NULL, fecha_hora_cierre DATETIME NOT NULL, turno_id INT NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_F641050269C5211E (turno_id), INDEX IDX_F6410502A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE categoria (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, tipo VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE detalle_venta (id INT AUTO_INCREMENT NOT NULL, descripcion_item VARCHAR(255) NOT NULL, cantidad INT NOT NULL, precio_unitario NUMERIC(10, 2) NOT NULL, sub_total NUMERIC(10, 2) NOT NULL, venta_id INT NOT NULL, producto_id INT NOT NULL, servicio_id INT NOT NULL, INDEX IDX_5191A401F2A5805D (venta_id), INDEX IDX_5191A4017645698E (producto_id), INDEX IDX_5191A40171CAA3E7 (servicio_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE factura (id INT AUTO_INCREMENT NOT NULL, razon_social VARCHAR(255) NOT NULL, cuit VARCHAR(25) NOT NULL, actividad_economica VARCHAR(100) NOT NULL, numero_factura VARCHAR(150) NOT NULL, tipo_factura VARCHAR(255) NOT NULL, importe_neto NUMERIC(10, 2) NOT NULL, importe_iva NUMERIC(10, 2) NOT NULL, descuento NUMERIC(10, 2) DEFAULT NULL, gasto_id INT NOT NULL, UNIQUE INDEX UNIQ_F9EBA009E96CF38D (gasto_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE gasto (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(255) NOT NULL, tipo VARCHAR(255) NOT NULL, monto_total NUMERIC(10, 2) NOT NULL, fecha_hora DATETIME NOT NULL, turno_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_AE43DA1469C5211E (turno_id), INDEX IDX_AE43DA14A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE gasto_eventual (id INT AUTO_INCREMENT NOT NULL, tipo VARCHAR(255) NOT NULL, nombre_proveedor VARCHAR(255) NOT NULL, telefono_contacto VARCHAR(50) DEFAULT NULL, gasto_id INT NOT NULL, UNIQUE INDEX UNIQ_9CEB0A34E96CF38D (gasto_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE movimiento_caja (id INT AUTO_INCREMENT NOT NULL, tipo VARCHAR(20) NOT NULL, motivo VARCHAR(255) NOT NULL, monto NUMERIC(10, 2) NOT NULL, fecha_hora DATETIME NOT NULL, turno_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_E780424469C5211E (turno_id), INDEX IDX_E7804244A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE producto (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, codigo_bp VARCHAR(20) NOT NULL, cantidad_stock INT NOT NULL, precio_venta_publico NUMERIC(10, 2) NOT NULL, categoria_id INT NOT NULL, INDEX IDX_A7BB06153397707A (categoria_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE servicio (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, activo TINYINT NOT NULL, categoria_id INT NOT NULL, INDEX IDX_CB86F22A3397707A (categoria_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE stock (id INT AUTO_INCREMENT NOT NULL, tipo_movimiento VARCHAR(255) NOT NULL, cantidad INT NOT NULL, costo_unitario NUMERIC(10, 2) DEFAULT NULL, fecha_hora DATETIME NOT NULL, observacion VARCHAR(255) DEFAULT NULL, producto_id INT NOT NULL, turno_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_4B3656607645698E (producto_id), INDEX IDX_4B36566069C5211E (turno_id), INDEX IDX_4B365660A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE turno (id INT AUTO_INCREMENT NOT NULL, fecha_apertura DATE NOT NULL, hora_inicio TIME NOT NULL, fecha_cierre DATE DEFAULT NULL, hora_cierre TIME DEFAULT NULL, saldo_inicial_caja NUMERIC(10, 2) NOT NULL, estado VARCHAR(20) NOT NULL, user_id INT NOT NULL, INDEX IDX_E7976762A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE venta (id INT AUTO_INCREMENT NOT NULL, fecha_hora DATETIME NOT NULL, forma_pago VARCHAR(255) NOT NULL, total NUMERIC(10, 2) NOT NULL, nombre_local VARCHAR(100) NOT NULL, turno_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_8FE7EE5569C5211E (turno_id), INDEX IDX_8FE7EE55A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE balance_caja ADD CONSTRAINT FK_F641050269C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE balance_caja ADD CONSTRAINT FK_F6410502A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE detalle_venta ADD CONSTRAINT FK_5191A401F2A5805D FOREIGN KEY (venta_id) REFERENCES venta (id)');
        $this->addSql('ALTER TABLE detalle_venta ADD CONSTRAINT FK_5191A4017645698E FOREIGN KEY (producto_id) REFERENCES producto (id)');
        $this->addSql('ALTER TABLE detalle_venta ADD CONSTRAINT FK_5191A40171CAA3E7 FOREIGN KEY (servicio_id) REFERENCES servicio (id)');
        $this->addSql('ALTER TABLE factura ADD CONSTRAINT FK_F9EBA009E96CF38D FOREIGN KEY (gasto_id) REFERENCES gasto (id)');
        $this->addSql('ALTER TABLE gasto ADD CONSTRAINT FK_AE43DA1469C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE gasto ADD CONSTRAINT FK_AE43DA14A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE gasto_eventual ADD CONSTRAINT FK_9CEB0A34E96CF38D FOREIGN KEY (gasto_id) REFERENCES gasto (id)');
        $this->addSql('ALTER TABLE movimiento_caja ADD CONSTRAINT FK_E780424469C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE movimiento_caja ADD CONSTRAINT FK_E7804244A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE producto ADD CONSTRAINT FK_A7BB06153397707A FOREIGN KEY (categoria_id) REFERENCES categoria (id)');
        $this->addSql('ALTER TABLE servicio ADD CONSTRAINT FK_CB86F22A3397707A FOREIGN KEY (categoria_id) REFERENCES categoria (id)');
        $this->addSql('ALTER TABLE stock ADD CONSTRAINT FK_4B3656607645698E FOREIGN KEY (producto_id) REFERENCES producto (id)');
        $this->addSql('ALTER TABLE stock ADD CONSTRAINT FK_4B36566069C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE stock ADD CONSTRAINT FK_4B365660A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE turno ADD CONSTRAINT FK_E7976762A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE venta ADD CONSTRAINT FK_8FE7EE5569C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE venta ADD CONSTRAINT FK_8FE7EE55A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE balance_caja DROP FOREIGN KEY FK_F641050269C5211E');
        $this->addSql('ALTER TABLE balance_caja DROP FOREIGN KEY FK_F6410502A76ED395');
        $this->addSql('ALTER TABLE detalle_venta DROP FOREIGN KEY FK_5191A401F2A5805D');
        $this->addSql('ALTER TABLE detalle_venta DROP FOREIGN KEY FK_5191A4017645698E');
        $this->addSql('ALTER TABLE detalle_venta DROP FOREIGN KEY FK_5191A40171CAA3E7');
        $this->addSql('ALTER TABLE factura DROP FOREIGN KEY FK_F9EBA009E96CF38D');
        $this->addSql('ALTER TABLE gasto DROP FOREIGN KEY FK_AE43DA1469C5211E');
        $this->addSql('ALTER TABLE gasto DROP FOREIGN KEY FK_AE43DA14A76ED395');
        $this->addSql('ALTER TABLE gasto_eventual DROP FOREIGN KEY FK_9CEB0A34E96CF38D');
        $this->addSql('ALTER TABLE movimiento_caja DROP FOREIGN KEY FK_E780424469C5211E');
        $this->addSql('ALTER TABLE movimiento_caja DROP FOREIGN KEY FK_E7804244A76ED395');
        $this->addSql('ALTER TABLE producto DROP FOREIGN KEY FK_A7BB06153397707A');
        $this->addSql('ALTER TABLE servicio DROP FOREIGN KEY FK_CB86F22A3397707A');
        $this->addSql('ALTER TABLE stock DROP FOREIGN KEY FK_4B3656607645698E');
        $this->addSql('ALTER TABLE stock DROP FOREIGN KEY FK_4B36566069C5211E');
        $this->addSql('ALTER TABLE stock DROP FOREIGN KEY FK_4B365660A76ED395');
        $this->addSql('ALTER TABLE turno DROP FOREIGN KEY FK_E7976762A76ED395');
        $this->addSql('ALTER TABLE venta DROP FOREIGN KEY FK_8FE7EE5569C5211E');
        $this->addSql('ALTER TABLE venta DROP FOREIGN KEY FK_8FE7EE55A76ED395');
        $this->addSql('DROP TABLE balance_caja');
        $this->addSql('DROP TABLE categoria');
        $this->addSql('DROP TABLE detalle_venta');
        $this->addSql('DROP TABLE factura');
        $this->addSql('DROP TABLE gasto');
        $this->addSql('DROP TABLE gasto_eventual');
        $this->addSql('DROP TABLE movimiento_caja');
        $this->addSql('DROP TABLE producto');
        $this->addSql('DROP TABLE servicio');
        $this->addSql('DROP TABLE stock');
        $this->addSql('DROP TABLE turno');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE venta');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
