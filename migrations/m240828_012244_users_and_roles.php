<?php

use yii\db\Migration;

/**
 * Class m240828_012244_users_and_roles
 */
class m240828_012244_users_and_roles extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Hapus tipe ENUM jika sudah ada
		$this->execute("DROP TYPE IF EXISTS gender_enum;");
		$this->execute("DROP TYPE IF EXISTS role_enum CASCADE;");

        // Buat tipe ENUM untuk gender dan role
        $this->execute("CREATE TYPE gender_enum AS ENUM ('laki-laki', 'perempuan')");
        $this->execute("CREATE TYPE role_enum AS ENUM ('admin', 'user')");

        // Membuat tabel user_roles
        $this->createTable('{{%user_roles}}', [
            'id' => $this->primaryKey(),
            'role' => "role_enum NOT NULL",
        ]);

        // Membuat tabel users
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'email' => $this->string()->notNull(),
            'username' => $this->string()->notNull(),
            'password' => $this->string()->notNull(),
            'fullname' => $this->string()->notNull(),
            'gender' => "gender_enum NOT NULL",
            'address' => $this->string()->notNull(),
            'phone' => $this->string(),
            'position' => $this->string(),
            'user_role_id' => $this->integer()->notNull(),
            'auth_key'=>$this->string()->notNull(),
            'access_token'=>$this->string()->notNull()
        ]);

        // Menambahkan foreign key pada tabel users yang mengacu ke user_roles
        $this->addForeignKey(
            'fk_users_user_roles',
            '{{%users}}',
            'user_role_id',
            '{{%user_roles}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Drop foreign key sebelum menghapus tabel
        $this->dropForeignKey('fk_users_user_roles', '{{%users}}');
        
        // Menghapus tabel users dan user_roles
        $this->dropTable('{{%users}}');
        $this->dropTable('{{%user_roles}}');

        // Menghapus tipe ENUM
        $this->execute("DROP TYPE IF EXISTS role_enum");
        $this->execute("DROP TYPE IF EXISTS gender_enum;");
        // echo "m240828_012244_users_and_roles cannot be reverted.\n";

        // return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240828_012244_users_and_roles cannot be reverted.\n";

        return false;
    }
    */
}
