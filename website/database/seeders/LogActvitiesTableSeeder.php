<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LogActvitiesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('log_actvities')->delete();
        
        \DB::table('log_actvities')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:10',
                'updated_at' => '2025-07-26 11:28:10',
            ),
            1 => 
            array (
                'id' => 2,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:43',
                'updated_at' => '2025-07-26 11:28:43',
            ),
            2 => 
            array (
                'id' => 3,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:59',
                'updated_at' => '2025-07-26 11:28:59',
            ),
            3 => 
            array (
                'id' => 4,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:29:47',
                'updated_at' => '2025-07-26 11:29:47',
            ),
            4 => 
            array (
                'id' => 5,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:30:09',
                'updated_at' => '2025-07-26 11:30:09',
            ),
            5 => 
            array (
                'id' => 6,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:30:31',
                'updated_at' => '2025-07-26 11:30:31',
            ),
            6 => 
            array (
                'id' => 7,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '6',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:04:14',
                'updated_at' => '2025-07-26 12:04:14',
            ),
            7 => 
            array (
                'id' => 8,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": null,
"deleted_at": "2025-07-26T12:04:41.000000Z",
"created_at": "2025-07-26T11:28:43.000000Z",
"updated_at": "2025-07-26T12:04:41.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:04:41',
                'updated_at' => '2025-07-26 12:04:41',
            ),
            8 => 
            array (
                'id' => 9,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '7',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:09:59',
                'updated_at' => '2025-07-26 12:09:59',
            ),
            9 => 
            array (
                'id' => 10,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '7',
                'changes' => '{
"id": 7,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": "<i class=\\"fa fa-laptop\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": null,
"deleted_at": "2025-07-26T12:10:52.000000Z",
"created_at": "2025-07-26T12:09:58.000000Z",
"updated_at": "2025-07-26T12:10:52.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:10:52',
                'updated_at' => '2025-07-26 12:10:52',
            ),
            10 => 
            array (
                'id' => 11,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T12:04:14.000000Z",
"to": "2025-07-26 12:11:05"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:11:05',
                'updated_at' => '2025-07-26 12:11:05',
            ),
            11 => 
            array (
                'id' => 12,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-sun\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:28:59.000000Z",
"to": "2025-07-26 12:17:57"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:17:57',
                'updated_at' => '2025-07-26 12:17:57',
            ),
            12 => 
            array (
                'id' => 13,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-circle-user\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:29:47.000000Z",
"to": "2025-07-26 12:20:15"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:20:15',
                'updated_at' => '2025-07-26 12:20:15',
            ),
            13 => 
            array (
                'id' => 14,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '8',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:22:09',
                'updated_at' => '2025-07-26 12:22:09',
            ),
            14 => 
            array (
                'id' => 15,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:22:38',
                'updated_at' => '2025-07-26 12:22:38',
            ),
            15 => 
            array (
                'id' => 16,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '10',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:23:15',
                'updated_at' => '2025-07-26 12:23:15',
            ),
            16 => 
            array (
                'id' => 17,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '11',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:26:54',
                'updated_at' => '2025-07-26 12:26:54',
            ),
            17 => 
            array (
                'id' => 18,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:27:58',
                'updated_at' => '2025-07-26 12:27:58',
            ),
            18 => 
            array (
                'id' => 19,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => '{
"url": {
"from": "\\/settings\\/role",
"to": "\\/settings\\/roles"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:30:31.000000Z",
"to": "2025-07-26 12:35:27"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:35:27',
                'updated_at' => '2025-07-26 12:35:27',
            ),
            19 => 
            array (
                'id' => 20,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:41:53',
                'updated_at' => '2025-07-26 12:41:53',
            ),
            20 => 
            array (
                'id' => 21,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:42:20',
                'updated_at' => '2025-07-26 12:42:20',
            ),
            21 => 
            array (
                'id' => 22,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:10:47',
                'updated_at' => '2025-07-26 13:10:47',
            ),
            22 => 
            array (
                'id' => 23,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:17:51',
                'updated_at' => '2025-07-26 13:17:51',
            ),
            23 => 
            array (
                'id' => 24,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:18:08',
                'updated_at' => '2025-07-26 13:18:08',
            ),
            24 => 
            array (
                'id' => 25,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:17:51.000000Z",
"to": "2025-07-26 13:28:50"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:28:50',
                'updated_at' => '2025-07-26 13:28:50',
            ),
            25 => 
            array (
                'id' => 26,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:18:08.000000Z",
"to": "2025-07-26 13:29:18"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:29:18',
                'updated_at' => '2025-07-26 13:29:18',
            ),
            26 => 
            array (
                'id' => 27,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:29:31',
                'updated_at' => '2025-07-26 13:29:31',
            ),
            27 => 
            array (
                'id' => 28,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:32:20',
                'updated_at' => '2025-07-26 13:32:20',
            ),
            28 => 
            array (
                'id' => 29,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:37:30',
                'updated_at' => '2025-07-26 13:37:30',
            ),
            29 => 
            array (
                'id' => 30,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:49:34',
                'updated_at' => '2025-07-26 13:49:34',
            ),
            30 => 
            array (
                'id' => 31,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => '{
"parent_id": {
"from": null,
"to": "11"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:49:34.000000Z",
"to": "2025-07-26 13:49:58"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:49:58',
                'updated_at' => '2025-07-26 13:49:58',
            ),
            31 => 
            array (
                'id' => 32,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '14',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:53:54',
                'updated_at' => '2025-07-26 13:53:54',
            ),
            32 => 
            array (
                'id' => 33,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '15',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:54:24',
                'updated_at' => '2025-07-26 13:54:24',
            ),
            33 => 
            array (
                'id' => 34,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:01:29',
                'updated_at' => '2025-07-26 14:01:29',
            ),
            34 => 
            array (
                'id' => 35,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '17',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:07',
                'updated_at' => '2025-07-26 14:21:07',
            ),
            35 => 
            array (
                'id' => 36,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:26',
                'updated_at' => '2025-07-26 14:21:26',
            ),
            36 => 
            array (
                'id' => 37,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => '{
"url": {
"from": "\\/pendaf",
"to": "\\/pendaftaran"
},
"parent_id": {
"from": null,
"to": "4"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:21:26.000000Z",
"to": "2025-07-26 14:21:51"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:51',
                'updated_at' => '2025-07-26 14:21:51',
            ),
            37 => 
            array (
                'id' => 38,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => '{
"url": {
"from": "\\/pendaftaran",
"to": "\\/daftar\\/baru"
},
"parent_id": {
"from": 4,
"to": "18"
},
"updated_at": {
"from": "2025-07-26T14:21:51.000000Z",
"to": "2025-07-26 14:22:38"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:22:38',
                'updated_at' => '2025-07-26 14:22:38',
            ),
            38 => 
            array (
                'id' => 39,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '19',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:24:00',
                'updated_at' => '2025-07-26 14:24:00',
            ),
            39 => 
            array (
                'id' => 40,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '20',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:25:14',
                'updated_at' => '2025-07-26 14:25:14',
            ),
            40 => 
            array (
                'id' => 41,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '21',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:26:58',
                'updated_at' => '2025-07-26 14:26:58',
            ),
            41 => 
            array (
                'id' => 42,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '22',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:27:39',
                'updated_at' => '2025-07-26 14:27:39',
            ),
            42 => 
            array (
                'id' => 43,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '23',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:28:27',
                'updated_at' => '2025-07-26 14:28:27',
            ),
            43 => 
            array (
                'id' => 44,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '23',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-percent\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:28:27.000000Z",
"to": "2025-07-26 14:29:16"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:29:16',
                'updated_at' => '2025-07-26 14:29:16',
            ),
            44 => 
            array (
                'id' => 45,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:30:12',
                'updated_at' => '2025-07-26 14:30:12',
            ),
            45 => 
            array (
                'id' => 46,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '25',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:31:47',
                'updated_at' => '2025-07-26 14:31:47',
            ),
            46 => 
            array (
                'id' => 47,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '26',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:32:42',
                'updated_at' => '2025-07-26 14:32:42',
            ),
            47 => 
            array (
                'id' => 48,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '27',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:33:31',
                'updated_at' => '2025-07-26 14:33:31',
            ),
            48 => 
            array (
                'id' => 49,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:34:11',
                'updated_at' => '2025-07-26 14:34:11',
            ),
            49 => 
            array (
                'id' => 50,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => '{
"url": {
"from": "\\/naik_kelas",
"to": "\\/naik"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:30:12.000000Z",
"to": "2025-07-26 14:40:50"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:40:50',
                'updated_at' => '2025-07-26 14:40:50',
            ),
            50 => 
            array (
                'id' => 51,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '29',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:41:16',
                'updated_at' => '2025-07-26 14:41:16',
            ),
            51 => 
            array (
                'id' => 52,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => '{
"title": {
"from": "Kenaikan Kelas",
"to": "Naik Kelas"
},
"updated_at": {
"from": "2025-07-26T14:40:50.000000Z",
"to": "2025-07-26 14:41:42"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:41:42',
                'updated_at' => '2025-07-26 14:41:42',
            ),
            52 => 
            array (
                'id' => 53,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '30',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:42:14',
                'updated_at' => '2025-07-26 14:42:14',
            ),
            53 => 
            array (
                'id' => 54,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '26',
                'changes' => '{
"title": {
"from": "Pemasukan Umum",
"to": "Pemasukan"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:32:42.000000Z",
"to": "2025-07-26 14:43:24"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:43:24',
                'updated_at' => '2025-07-26 14:43:24',
            ),
            54 => 
            array (
                'id' => 55,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"alamat": {
"from": null,
"to": "Bekasi"
},
"email": {
"from": null,
"to": "armaniyyah@gmail.com"
},
"phone": {
"from": null,
"to": "085161145097"
},
"base_url": {
"from": null,
"to": "http:\\/\\/127.0.0.1:8000\\/"
},
"logo": {
"from": null,
"to": "logo_20250726160307.png"
},
"background": {
"from": null,
"to": "background_20250726160307.jpg"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": null,
"to": "2025-07-26 16:03:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:03:07',
                'updated_at' => '2025-07-26 16:03:07',
            ),
            55 => 
            array (
                'id' => 56,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"url": {
"from": "users\\/data",
"to": "\\/users\\/data"
},
"parent_id": {
"from": 3,
"to": null
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T12:22:38.000000Z",
"to": "2025-07-26 16:15:27"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:15:27',
                'updated_at' => '2025-07-26 16:15:27',
            ),
            56 => 
            array (
                'id' => 57,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"parent_id": {
"from": null,
"to": "8"
},
"updated_at": {
"from": "2025-07-26T16:15:27.000000Z",
"to": "2025-07-26 16:16:35"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:16:35',
                'updated_at' => '2025-07-26 16:16:35',
            ),
            57 => 
            array (
                'id' => 58,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"parent_id": {
"from": 8,
"to": "9"
},
"updated_at": {
"from": "2025-07-26T16:16:35.000000Z",
"to": "2025-07-26 16:17:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:17:07',
                'updated_at' => '2025-07-26 16:17:07',
            ),
            58 => 
            array (
                'id' => 59,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:45:59',
                'updated_at' => '2025-07-26 16:45:59',
            ),
            59 => 
            array (
                'id' => 60,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"role_id": {
"from": 1,
"to": "2"
},
"updated_at": {
"from": "2025-07-26T08:15:08.000000Z",
"to": "2025-07-26 16:54:14"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:54:14',
                'updated_at' => '2025-07-26 16:54:14',
            ),
            60 => 
            array (
                'id' => 61,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:54:45',
                'updated_at' => '2025-07-26 16:54:45',
            ),
            61 => 
            array (
                'id' => 62,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:55:25',
                'updated_at' => '2025-07-26 16:55:25',
            ),
            62 => 
            array (
                'id' => 63,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:56:41',
                'updated_at' => '2025-07-26 16:56:41',
            ),
            63 => 
            array (
                'id' => 64,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:56:46',
                'updated_at' => '2025-07-26 16:56:46',
            ),
            64 => 
            array (
                'id' => 65,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T13:28:50.000000Z",
"to": "2025-07-26 17:04:24"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:24',
                'updated_at' => '2025-07-26 17:04:24',
            ),
            65 => 
            array (
                'id' => 66,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:45',
                'updated_at' => '2025-07-26 17:04:45',
            ),
            66 => 
            array (
                'id' => 67,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:59',
                'updated_at' => '2025-07-26 17:04:59',
            ),
            67 => 
            array (
                'id' => 68,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:05:10',
                'updated_at' => '2025-07-26 17:05:10',
            ),
            68 => 
            array (
                'id' => 69,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:09:41',
                'updated_at' => '2025-07-26 17:09:41',
            ),
            69 => 
            array (
                'id' => 70,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:22:50',
                'updated_at' => '2025-07-26 17:22:50',
            ),
            70 => 
            array (
                'id' => 71,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:23:47',
                'updated_at' => '2025-07-26 17:23:47',
            ),
            71 => 
            array (
                'id' => 72,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:15:42',
                'updated_at' => '2025-07-27 03:15:42',
            ),
            72 => 
            array (
                'id' => 73,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:13',
                'updated_at' => '2025-07-27 03:16:13',
            ),
            73 => 
            array (
                'id' => 74,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:18',
                'updated_at' => '2025-07-27 03:16:18',
            ),
            74 => 
            array (
                'id' => 75,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:38',
                'updated_at' => '2025-07-27 03:16:38',
            ),
            75 => 
            array (
                'id' => 76,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:53',
                'updated_at' => '2025-07-27 03:16:53',
            ),
            76 => 
            array (
                'id' => 77,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"username": {
"from": "rifqimunawar",
"to": "rifqimunawar"
},
"updated_at": {
"from": "2025-07-27T03:57:25.000000Z",
"to": "2025-07-27 03:57:25"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:57:25',
                'updated_at' => '2025-07-27 03:57:25',
            ),
            77 => 
            array (
                'id' => 78,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:18:19',
                'updated_at' => '2025-07-27 04:18:19',
            ),
            78 => 
            array (
                'id' => 79,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:18:34',
                'updated_at' => '2025-07-27 04:18:34',
            ),
            79 => 
            array (
                'id' => 80,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"img": {
"from": "img_20250727042013.jpg",
"to": "img_20250727042013.jpg"
},
"updated_at": {
"from": "2025-07-27T04:20:13.000000Z",
"to": "2025-07-27 04:20:13"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:20:13',
                'updated_at' => '2025-07-27 04:20:13',
            ),
            80 => 
            array (
                'id' => 81,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"img": {
"from": "profile_rifqimunawar20250727042932.jpg",
"to": "profile_rifqimunawar20250727042932.jpg"
},
"updated_at": {
"from": "2025-07-27T04:29:32.000000Z",
"to": "2025-07-27 04:29:32"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:29:32',
                'updated_at' => '2025-07-27 04:29:32',
            ),
            81 => 
            array (
                'id' => 82,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update Profile User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:42:18',
                'updated_at' => '2025-07-27 04:42:18',
            ),
            82 => 
            array (
                'id' => 83,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"logo": {
"from": "logo_20250726160307.png",
"to": "logo_20250727044610.png"
},
"updated_by": {
"from": "admin",
"to": "rifqimunawar"
},
"updated_at": {
"from": "2025-07-26T16:03:07.000000Z",
"to": "2025-07-27 04:46:10"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:46:10',
                'updated_at' => '2025-07-27 04:46:10',
            ),
            83 => 
            array (
                'id' => 84,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "Armaniyyah",
"to": "ARMANIYYAH"
},
"updated_at": {
"from": "2025-07-27T04:46:10.000000Z",
"to": "2025-07-27 04:56:01"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:56:01',
                'updated_at' => '2025-07-27 04:56:01',
            ),
            84 => 
            array (
                'id' => 85,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:12',
                'updated_at' => '2025-07-27 05:59:12',
            ),
            85 => 
            array (
                'id' => 86,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update Profile User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:18',
                'updated_at' => '2025-07-27 05:59:18',
            ),
            86 => 
            array (
                'id' => 87,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"username": {
"from": "rifqimunawar",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T05:59:18.000000Z",
"to": "2025-07-27 05:59:56"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:56',
                'updated_at' => '2025-07-27 05:59:56',
            ),
            87 => 
            array (
                'id' => 88,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": null,
"to": "Administrator"
},
"email": {
"from": "beatty.joseph@example.com",
"to": "admin@gmail.com"
},
"updated_at": {
"from": "2025-07-26T16:54:14.000000Z",
"to": "2025-07-27 06:00:15"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:00:15',
                'updated_at' => '2025-07-27 06:00:15',
            ),
            88 => 
            array (
                'id' => 89,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:35:40',
                'updated_at' => '2025-07-27 06:35:40',
            ),
            89 => 
            array (
                'id' => 90,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:39:02',
                'updated_at' => '2025-07-27 06:39:02',
            ),
            90 => 
            array (
                'id' => 91,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"nama_jenjang": {
"from": "SD",
"to": "SD Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T06:39:02.000000Z",
"to": "2025-07-27 06:43:32"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:32',
                'updated_at' => '2025-07-27 06:43:32',
            ),
            91 => 
            array (
                'id' => 92,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"nama_jenjang": {
"from": "SD Update",
"to": "SD"
},
"updated_at": {
"from": "2025-07-27T06:43:32.000000Z",
"to": "2025-07-27 06:43:39"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:39',
                'updated_at' => '2025-07-27 06:43:39',
            ),
            92 => 
            array (
                'id' => 93,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "18bd834a-efc9-4265-b74a-ce4331d4a217",
"nama_jenjang": "SD",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-07-27T06:43:43.000000Z",
"created_at": "2025-07-27T06:39:02.000000Z",
"updated_at": "2025-07-27T06:43:43.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:43',
                'updated_at' => '2025-07-27 06:43:43',
            ),
            93 => 
            array (
                'id' => 94,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:35',
                'updated_at' => '2025-07-27 06:44:35',
            ),
            94 => 
            array (
                'id' => 95,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:43',
                'updated_at' => '2025-07-27 06:44:43',
            ),
            95 => 
            array (
                'id' => 96,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:50',
                'updated_at' => '2025-07-27 06:44:50',
            ),
            96 => 
            array (
                'id' => 97,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah TahunAjar',
                'model_type' => 'Modules\\Master\\Models\\TahunAjar',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:57:05',
                'updated_at' => '2025-07-27 06:57:05',
            ),
            97 => 
            array (
                'id' => 98,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T13:29:18.000000Z",
"to": "2025-07-27 07:38:08"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:38:08',
                'updated_at' => '2025-07-27 07:38:08',
            ),
            98 => 
            array (
                'id' => 99,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:38:30',
                'updated_at' => '2025-07-27 07:38:30',
            ),
            99 => 
            array (
                'id' => 100,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "rifqimunawar",
"to": "admin"
},
"updated_at": {
"from": "2025-07-27T04:56:01.000000Z",
"to": "2025-07-27 07:43:41"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:43:41',
                'updated_at' => '2025-07-27 07:43:41',
            ),
            100 => 
            array (
                'id' => 101,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:45:50',
                'updated_at' => '2025-07-27 07:45:50',
            ),
            101 => 
            array (
                'id' => 102,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:45:55',
                'updated_at' => '2025-07-27 07:45:55',
            ),
            102 => 
            array (
                'id' => 103,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:55:08',
                'updated_at' => '2025-07-27 07:55:08',
            ),
            103 => 
            array (
                'id' => 104,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": "<i class=\\"fa fa-laptop\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "admin",
"deleted_by": "Administrator",
"deleted_at": "2025-07-27T07:55:18.000000Z",
"created_at": "2025-07-25T12:04:14.000000Z",
"updated_at": "2025-07-27T07:55:18.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:55:18',
                'updated_at' => '2025-07-27 07:55:18',
            ),
            104 => 
            array (
                'id' => 105,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/menu"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:58:20',
                'updated_at' => '2025-07-27 07:58:20',
            ),
            105 => 
            array (
                'id' => 106,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:03:07',
                'updated_at' => '2025-07-27 08:03:07',
            ),
            106 => 
            array (
                'id' => 107,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:03:53',
                'updated_at' => '2025-07-27 08:03:53',
            ),
            107 => 
            array (
                'id' => 108,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: User Data_/users/data',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:07:33',
                'updated_at' => '2025-07-27 08:07:33',
            ),
            108 => 
            array (
                'id' => 109,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: User Data_/users/data',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:07:39',
                'updated_at' => '2025-07-27 08:07:39',
            ),
            109 => 
            array (
                'id' => 110,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:09:22',
                'updated_at' => '2025-07-27 08:09:22',
            ),
            110 => 
            array (
                'id' => 111,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:30:48',
                'updated_at' => '2025-07-27 10:30:48',
            ),
            111 => 
            array (
                'id' => 112,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Jurusan_/master/jurusan',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/master\\/jurusan"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:05',
                'updated_at' => '2025-07-27 10:31:05',
            ),
            112 => 
            array (
                'id' => 113,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:09',
                'updated_at' => '2025-07-27 10:31:09',
            ),
            113 => 
            array (
                'id' => 114,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:13',
                'updated_at' => '2025-07-27 10:31:13',
            ),
            114 => 
            array (
                'id' => 115,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jurusan',
                'model_type' => 'Modules\\Master\\Models\\Jurusan',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:20',
                'updated_at' => '2025-07-27 10:31:20',
            ),
            115 => 
            array (
                'id' => 116,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jurusan',
                'model_type' => 'Modules\\Master\\Models\\Jurusan',
                'model_id' => '1',
                'changes' => '{
"jurusan": {
"from": "Teknik Informatika",
"to": "Sastra Ekonomi"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:31:20.000000Z",
"to": "2025-07-27 10:31:39"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:39',
                'updated_at' => '2025-07-27 10:31:39',
            ),
            116 => 
            array (
                'id' => 117,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:33:56',
                'updated_at' => '2025-07-27 10:33:56',
            ),
            117 => 
            array (
                'id' => 118,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"url": {
"from": "master\\/rekening",
"to": "\\/master\\/rekening"
},
"parent_id": {
"from": 11,
"to": null
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:01:29.000000Z",
"to": "2025-07-27 10:37:17"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:37:17',
                'updated_at' => '2025-07-27 10:37:17',
            ),
            118 => 
            array (
                'id' => 119,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"parent_id": {
"from": null,
"to": "9"
},
"updated_at": {
"from": "2025-07-27T10:37:17.000000Z",
"to": "2025-07-27 10:38:00"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:38:00',
                'updated_at' => '2025-07-27 10:38:00',
            ),
            119 => 
            array (
                'id' => 120,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:10',
                'updated_at' => '2025-07-27 10:56:10',
            ),
            120 => 
            array (
                'id' => 121,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:30',
                'updated_at' => '2025-07-27 10:56:30',
            ),
            121 => 
            array (
                'id' => 122,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:56:10.000000Z",
"to": "2025-07-27 11:01:09"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:01:09',
                'updated_at' => '2025-07-27 11:01:09',
            ),
            122 => 
            array (
                'id' => 123,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:56:30.000000Z",
"to": "2025-07-27 11:01:41"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:01:41',
                'updated_at' => '2025-07-27 11:01:41',
            ),
            123 => 
            array (
                'id' => 124,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:03:06',
                'updated_at' => '2025-07-27 11:03:06',
            ),
            124 => 
            array (
                'id' => 125,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:04:56',
                'updated_at' => '2025-07-27 11:04:56',
            ),
            125 => 
            array (
                'id' => 126,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => '{
"jenjang_id": {
"from": null,
"to": "2"
},
"updated_at": {
"from": "2025-07-27T11:01:41.000000Z",
"to": "2025-07-27 11:05:04"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:05:04',
                'updated_at' => '2025-07-27 11:05:04',
            ),
            126 => 
            array (
                'id' => 127,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:00',
                'updated_at' => '2025-07-27 11:06:00',
            ),
            127 => 
            array (
                'id' => 128,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:15',
                'updated_at' => '2025-07-27 11:06:15',
            ),
            128 => 
            array (
                'id' => 129,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => '{
"rekening": {
"from": "BRI",
"to": "BRI Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T11:06:15.000000Z",
"to": "2025-07-27 11:06:26"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:26',
                'updated_at' => '2025-07-27 11:06:26',
            ),
            129 => 
            array (
                'id' => 130,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => '{
"id": 2,
"uuid": "3453a5fc-ff3f-41e4-917e-88ac77ab9215",
"rekening": "BRI Update",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-07-27T11:06:30.000000Z",
"created_at": "2025-07-27T11:06:15.000000Z",
"updated_at": "2025-07-27T11:06:30.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:30',
                'updated_at' => '2025-07-27 11:06:30',
            ),
            130 => 
            array (
                'id' => 131,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 14:33:10',
                'updated_at' => '2025-07-27 14:33:10',
            ),
            131 => 
            array (
                'id' => 132,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '20',
                'changes' => '{
"title": {
"from": "Pindah Masuk",
"to": "Siswa Pindahan"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:25:14.000000Z",
"to": "2025-07-27 14:45:31"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 14:45:31',
                'updated_at' => '2025-07-27 14:45:31',
            ),
            132 => 
            array (
                'id' => 133,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:26:08',
                'updated_at' => '2025-09-12 09:26:08',
            ),
            133 => 
            array (
                'id' => 134,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:28:41',
                'updated_at' => '2025-09-12 09:28:41',
            ),
            134 => 
            array (
                'id' => 135,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:28:46',
                'updated_at' => '2025-09-12 09:28:46',
            ),
            135 => 
            array (
                'id' => 136,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:32:32',
                'updated_at' => '2025-09-12 09:32:32',
            ),
            136 => 
            array (
                'id' => 137,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-29 12:06:19',
                'updated_at' => '2025-09-29 12:06:19',
            ),
            137 => 
            array (
                'id' => 138,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:50:18',
                'updated_at' => '2025-10-05 09:50:18',
            ),
            138 => 
            array (
                'id' => 139,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Role Management_/settings/role',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/role"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:16',
                'updated_at' => '2025-10-05 09:52:16',
            ),
            139 => 
            array (
                'id' => 140,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:41',
                'updated_at' => '2025-10-05 09:52:41',
            ),
            140 => 
            array (
                'id' => 141,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:45',
                'updated_at' => '2025-10-05 09:52:45',
            ),
            141 => 
            array (
                'id' => 142,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:54',
                'updated_at' => '2025-10-05 09:52:54',
            ),
            142 => 
            array (
                'id' => 143,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "ARMANIYYAH",
"to": "PMII KOTA BANDUNG"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T07:43:41.000000Z",
"to": "2025-10-05 09:54:46"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:54:46',
                'updated_at' => '2025-10-05 09:54:46',
            ),
            143 => 
            array (
                'id' => 144,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "PMII KOTA BANDUNG",
"to": "PMII BANDUNG"
},
"updated_at": {
"from": "2025-10-05T09:54:46.000000Z",
"to": "2025-10-05 09:54:55"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:54:55',
                'updated_at' => '2025-10-05 09:54:55',
            ),
            144 => 
            array (
                'id' => 145,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "PMII BANDUNG",
"to": "PMII"
},
"updated_at": {
"from": "2025-10-05T09:54:55.000000Z",
"to": "2025-10-05 09:55:03"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:55:03',
                'updated_at' => '2025-10-05 09:55:03',
            ),
            145 => 
            array (
                'id' => 146,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"logo": {
"from": "logo_20250727044610.png",
"to": "logo_20251005095607.png"
},
"updated_at": {
"from": "2025-10-05T09:55:03.000000Z",
"to": "2025-10-05 09:56:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:56:07',
                'updated_at' => '2025-10-05 09:56:07',
            ),
            146 => 
            array (
                'id' => 147,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"role_name": {
"from": "Staff Keuangan",
"to": "Anggota Kader"
},
"updated_at": {
"from": "2025-07-27T07:38:08.000000Z",
"to": "2025-10-05 10:04:05"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:05',
                'updated_at' => '2025-10-05 10:04:05',
            ),
            147 => 
            array (
                'id' => 148,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:17',
                'updated_at' => '2025-10-05 10:04:17',
            ),
            148 => 
            array (
                'id' => 149,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:27',
                'updated_at' => '2025-10-05 10:04:27',
            ),
            149 => 
            array (
                'id' => 150,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '4',
                'changes' => '{
"role_name": {
"from": "Pengurus Cabang",
"to": "Pengurus Komisariat"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:04:27.000000Z",
"to": "2025-10-05 10:04:37"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:37',
                'updated_at' => '2025-10-05 10:04:37',
            ),
            150 => 
            array (
                'id' => 151,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:47',
                'updated_at' => '2025-10-05 10:04:47',
            ),
            151 => 
            array (
                'id' => 152,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:15:08',
                'updated_at' => '2025-10-05 10:15:08',
            ),
            152 => 
            array (
                'id' => 153,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "Administrator",
"to": "Damar"
},
"username": {
"from": "admin",
"to": "damar"
},
"email": {
"from": "admin@gmail.com",
"to": "damar@gmail.com"
},
"password": {
"from": "$2y$12$thoIWdW2R27\\/PLRHG6t9V.DwsrL\\/bla3Asd6f9VRwx7OiZ0qHNwJK",
"to": "$2y$12$sx9IAwneK9O1eXcO0f68GeZysefEgET1HOlDFxeSM\\/.6xki7NLN1O"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T06:00:15.000000Z",
"to": "2025-10-05 10:16:06"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:16:06',
                'updated_at' => '2025-10-05 10:16:06',
            ),
            153 => 
            array (
                'id' => 154,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:17:04',
                'updated_at' => '2025-10-05 10:17:04',
            ),
            154 => 
            array (
                'id' => 155,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:17:45',
                'updated_at' => '2025-10-05 10:17:45',
            ),
            155 => 
            array (
                'id' => 156,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:18:49',
                'updated_at' => '2025-10-05 10:18:49',
            ),
            156 => 
            array (
                'id' => 157,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"role_name": {
"from": "System Adminstrator ( IT )",
"to": "IT PMII Cabang"
},
"updated_at": {
"from": "2025-07-26T17:04:24.000000Z",
"to": "2025-10-05 10:19:13"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:19:13',
                'updated_at' => '2025-10-05 10:19:13',
            ),
            157 => 
            array (
                'id' => 158,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:34:11.000000Z",
"to": "2025-10-05 10:20:10"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:10',
                'updated_at' => '2025-10-05 10:20:10',
            ),
            158 => 
            array (
                'id' => 159,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:27:58.000000Z",
"to": "2025-10-05 10:20:18"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:18',
                'updated_at' => '2025-10-05 10:20:18',
            ),
            159 => 
            array (
                'id' => 160,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:26',
                'updated_at' => '2025-10-05 10:20:26',
            ),
            160 => 
            array (
                'id' => 161,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:35',
                'updated_at' => '2025-10-05 10:20:35',
            ),
            161 => 
            array (
                'id' => 162,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:54',
                'updated_at' => '2025-10-05 10:20:54',
            ),
            162 => 
            array (
                'id' => 163,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "0"
},
"updated_at": {
"from": "2025-10-05T10:20:18.000000Z",
"to": "2025-10-05 10:24:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:07',
                'updated_at' => '2025-10-05 10:24:07',
            ),
            163 => 
            array (
                'id' => 164,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 10:24:14"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:14',
                'updated_at' => '2025-10-05 10:24:14',
            ),
            164 => 
            array (
                'id' => 165,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:17:57.000000Z",
"to": "2025-10-05 10:24:21"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:21',
                'updated_at' => '2025-10-05 10:24:21',
            ),
            165 => 
            array (
                'id' => 166,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '4',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T11:30:09.000000Z",
"to": "2025-10-05 10:24:29"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:29',
                'updated_at' => '2025-10-05 10:24:29',
            ),
            166 => 
            array (
                'id' => 167,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:35:27.000000Z",
"to": "2025-10-05 10:24:37"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:37',
                'updated_at' => '2025-10-05 10:24:37',
            ),
            167 => 
            array (
                'id' => 168,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '8',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:22:09.000000Z",
"to": "2025-10-05 10:24:44"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:44',
                'updated_at' => '2025-10-05 10:24:44',
            ),
            168 => 
            array (
                'id' => 169,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:20:15.000000Z",
"to": "2025-10-05 10:24:54"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:54',
                'updated_at' => '2025-10-05 10:24:54',
            ),
            169 => 
            array (
                'id' => 170,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T16:17:07.000000Z",
"to": "2025-10-05 10:25:05"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:05',
                'updated_at' => '2025-10-05 10:25:05',
            ),
            170 => 
            array (
                'id' => 171,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:14',
                'updated_at' => '2025-10-05 10:25:14',
            ),
            171 => 
            array (
                'id' => 172,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '10',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:23:15.000000Z",
"to": "2025-10-05 10:25:25"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:25',
                'updated_at' => '2025-10-05 10:25:25',
            ),
            172 => 
            array (
                'id' => 173,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '11',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:26:54.000000Z",
"to": "2025-10-05 10:25:32"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:32',
                'updated_at' => '2025-10-05 10:25:32',
            ),
            173 => 
            array (
                'id' => 174,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '31',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:26:22',
                'updated_at' => '2025-10-05 10:26:22',
            ),
            174 => 
            array (
                'id' => 175,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '31',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:26:22.000000Z",
"to": "2025-10-05 10:30:23"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:30:23',
                'updated_at' => '2025-10-05 10:30:23',
            ),
            175 => 
            array (
                'id' => 176,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:31:08',
                'updated_at' => '2025-10-05 10:31:08',
            ),
            176 => 
            array (
                'id' => 177,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:31:53',
                'updated_at' => '2025-10-05 10:31:53',
            ),
            177 => 
            array (
                'id' => 178,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '33',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:32:13',
                'updated_at' => '2025-10-05 10:32:13',
            ),
            178 => 
            array (
                'id' => 179,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '34',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:32:34',
                'updated_at' => '2025-10-05 10:32:34',
            ),
            179 => 
            array (
                'id' => 180,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '35',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:32:52',
                'updated_at' => '2025-10-05 10:32:52',
            ),
            180 => 
            array (
                'id' => 181,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '36',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:33:30',
                'updated_at' => '2025-10-05 10:33:30',
            ),
            181 => 
            array (
                'id' => 182,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '37',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:33:54',
                'updated_at' => '2025-10-05 10:33:54',
            ),
            182 => 
            array (
                'id' => 183,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '38',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:34:21',
                'updated_at' => '2025-10-05 10:34:21',
            ),
            183 => 
            array (
                'id' => 184,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '39',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:34:50',
                'updated_at' => '2025-10-05 10:34:50',
            ),
            184 => 
            array (
                'id' => 185,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '40',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:35:19',
                'updated_at' => '2025-10-05 10:35:19',
            ),
            185 => 
            array (
                'id' => 186,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '41',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:36:05',
                'updated_at' => '2025-10-05 10:36:05',
            ),
            186 => 
            array (
                'id' => 187,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '42',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:36:37',
                'updated_at' => '2025-10-05 10:36:37',
            ),
            187 => 
            array (
                'id' => 188,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:36:53',
                'updated_at' => '2025-10-05 10:36:53',
            ),
            188 => 
            array (
                'id' => 189,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-battery-half\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:31:53.000000Z",
"to": "2025-10-05 10:38:22"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:38:22',
                'updated_at' => '2025-10-05 10:38:22',
            ),
            189 => 
            array (
                'id' => 190,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '34',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-brands fa-pagelines\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:32:33.000000Z",
"to": "2025-10-05 10:39:14"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:39:14',
                'updated_at' => '2025-10-05 10:39:14',
            ),
            190 => 
            array (
                'id' => 191,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"icon": {
"from": "<i class=\\"fa-solid fa-battery-half\\"><\\/i>",
"to": "<i class=\\"fa-solid fa-tree\\"><\\/i>"
},
"updated_at": {
"from": "2025-10-05T10:38:22.000000Z",
"to": "2025-10-05 10:39:43"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:39:43',
                'updated_at' => '2025-10-05 10:39:43',
            ),
            191 => 
            array (
                'id' => 192,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '36',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-book\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:33:30.000000Z",
"to": "2025-10-05 10:40:26"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:40:26',
                'updated_at' => '2025-10-05 10:40:26',
            ),
            192 => 
            array (
                'id' => 193,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '37',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-brands fa-blogger\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:33:54.000000Z",
"to": "2025-10-05 10:41:00"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:41:00',
                'updated_at' => '2025-10-05 10:41:00',
            ),
            193 => 
            array (
                'id' => 194,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '43',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:42:02',
                'updated_at' => '2025-10-05 10:42:02',
            ),
            194 => 
            array (
                'id' => 195,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '44',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:42:28',
                'updated_at' => '2025-10-05 10:42:28',
            ),
            195 => 
            array (
                'id' => 196,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '41',
                'changes' => '{
"icon": {
"from": "<i class=\\"fa-solid fa-book\\"><\\/i>",
"to": "<i class=\\"fa-regular fa-clipboard\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:36:05.000000Z",
"to": "2025-10-05 10:45:45"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:45:45',
                'updated_at' => '2025-10-05 10:45:45',
            ),
            196 => 
            array (
                'id' => 197,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:35',
                'updated_at' => '2025-10-05 11:01:35',
            ),
            197 => 
            array (
                'id' => 198,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:37',
                'updated_at' => '2025-10-05 11:01:37',
            ),
            198 => 
            array (
                'id' => 199,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:38',
                'updated_at' => '2025-10-05 11:01:38',
            ),
            199 => 
            array (
                'id' => 200,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:40',
                'updated_at' => '2025-10-05 11:01:40',
            ),
            200 => 
            array (
                'id' => 201,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:28:31',
                'updated_at' => '2025-10-05 18:28:31',
            ),
            201 => 
            array (
                'id' => 202,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:54:12',
                'updated_at' => '2025-10-05 18:54:12',
            ),
            202 => 
            array (
                'id' => 203,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '31',
                'changes' => '{
"url": {
"from": "\\/master\\/kaderisasi",
"to": "\\/master\\/level-kaderisasi"
},
"updated_at": {
"from": "2025-10-05T10:30:23.000000Z",
"to": "2025-10-05 18:54:58"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:54:58',
                'updated_at' => '2025-10-05 18:54:58',
            ),
            203 => 
            array (
                'id' => 204,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '1',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "Pra Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "31618bf7-c090-4cfa-a3b8-2095cda86627"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:55:14"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:55:14"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:55:14',
                'updated_at' => '2025-10-05 18:55:14',
            ),
            204 => 
            array (
                'id' => 205,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '1',
                'changes' => '{
"level_kaderisasi": {
"from": "Pra Mapaba",
"to": "Pra Mapaba Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T18:55:14.000000Z",
"to": "2025-10-05 18:57:52"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:57:52',
                'updated_at' => '2025-10-05 18:57:52',
            ),
            205 => 
            array (
                'id' => 206,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '2',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "Pra Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "a6189824-02d5-439f-8f32-f4f2b4725a3c"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:58:17"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:58:17"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:58:17',
                'updated_at' => '2025-10-05 18:58:17',
            ),
            206 => 
            array (
                'id' => 207,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "31618bf7-c090-4cfa-a3b8-2095cda86627",
"level_kaderisasi": "Pra Mapaba Update",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-10-05T18:59:08.000000Z",
"created_at": "2025-10-05T18:55:14.000000Z",
"updated_at": "2025-10-05T18:59:08.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/1/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:09',
                'updated_at' => '2025-10-05 18:59:09',
            ),
            207 => 
            array (
                'id' => 208,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '3',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "c333feb5-f8e2-465a-ada2-6957151fc560"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:20"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:20"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:20',
                'updated_at' => '2025-10-05 18:59:20',
            ),
            208 => 
            array (
                'id' => 209,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '4',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "PKD"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "9998e347-9d40-4f64-96bb-48dbb5e06e5a"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:28"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:28"
},
"id": {
"from": null,
"to": 4
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:28',
                'updated_at' => '2025-10-05 18:59:28',
            ),
            209 => 
            array (
                'id' => 210,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '5',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "PKL"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "ee8f584c-8de9-445c-97cf-3dec234b73d7"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:36"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:36"
},
"id": {
"from": null,
"to": 5
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:36',
                'updated_at' => '2025-10-05 18:59:36',
            ),
            210 => 
            array (
                'id' => 211,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '6',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "PKN"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "d163bb8f-8938-463f-83a0-757281cf5f71"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:43"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:43"
},
"id": {
"from": null,
"to": 6
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:43',
                'updated_at' => '2025-10-05 18:59:43',
            ),
            211 => 
            array (
                'id' => 212,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '33',
                'changes' => '{
"title": {
"from": "Data Komisariat",
"to": "Komisariat"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:32:13.000000Z",
"to": "2025-10-05 19:16:01"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 19:16:01',
                'updated_at' => '2025-10-05 19:16:01',
            ),
            212 => 
            array (
                'id' => 213,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"parent_id": {
"from": null,
"to": "11"
},
"updated_at": {
"from": "2025-10-05T10:39:43.000000Z",
"to": "2025-10-05 19:35:28"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 19:35:28',
                'updated_at' => '2025-10-05 19:35:28',
            ),
            213 => 
            array (
                'id' => 214,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '42',
                'changes' => '{
"id": 42,
"title": "Agenda",
"url": "\\/laporan\\/agenda",
"icon": null,
"caret": 0,
"is_aktif": 1,
"parent_id": 41,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:00.000000Z",
"created_at": "2025-10-05T10:36:37.000000Z",
"updated_at": "2025-10-05T20:33:00.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/42/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:00',
                'updated_at' => '2025-10-05 20:33:00',
            ),
            214 => 
            array (
                'id' => 215,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"id": 12,
"title": "Jenjang",
"url": "\\/master\\/jenjang",
"icon": null,
"caret": 0,
"is_aktif": 0,
"parent_id": 11,
"created_by": "admin",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:13.000000Z",
"created_at": "2025-07-26T12:27:58.000000Z",
"updated_at": "2025-10-05T20:33:13.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/12/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:13',
                'updated_at' => '2025-10-05 20:33:13',
            ),
            215 => 
            array (
                'id' => 216,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => '{
"id": 13,
"title": "Tahun Ajaran",
"url": "\\/master\\/tahun_ajar",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "admin",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:22.000000Z",
"created_at": "2025-07-26T13:49:34.000000Z",
"updated_at": "2025-10-05T20:33:22.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/13/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:22',
                'updated_at' => '2025-10-05 20:33:22',
            ),
            216 => 
            array (
                'id' => 217,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '14',
                'changes' => '{
"id": 14,
"title": "Jurusan",
"url": "\\/master\\/jurusan",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:29.000000Z",
"created_at": "2025-07-26T13:53:54.000000Z",
"updated_at": "2025-10-05T20:33:29.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/14/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:29',
                'updated_at' => '2025-10-05 20:33:29',
            ),
            217 => 
            array (
                'id' => 218,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '15',
                'changes' => '{
"id": 15,
"title": "Kelas",
"url": "\\/master\\/kelas",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:36.000000Z",
"created_at": "2025-07-26T13:54:24.000000Z",
"updated_at": "2025-10-05T20:33:36.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/15/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:36',
                'updated_at' => '2025-10-05 20:33:36',
            ),
            218 => 
            array (
                'id' => 219,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"id": 16,
"title": "Rekening Bank",
"url": "\\/master\\/rekening",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:43.000000Z",
"created_at": "2025-07-26T14:01:29.000000Z",
"updated_at": "2025-10-05T20:33:43.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/16/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:43',
                'updated_at' => '2025-10-05 20:33:43',
            ),
            219 => 
            array (
                'id' => 220,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"id": 32,
"title": "Komisariat",
"url": "\\/komisariat",
"icon": "<i class=\\"fa-solid fa-tree\\"><\\/i>",
"caret": "on",
"is_aktif": 1,
"parent_id": 11,
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:57.000000Z",
"created_at": "2025-10-05T10:31:53.000000Z",
"updated_at": "2025-10-05T20:33:57.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/32/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:57',
                'updated_at' => '2025-10-05 20:33:57',
            ),
            220 => 
            array (
                'id' => 221,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '17',
                'changes' => '{
"id": 17,
"title": "Pendaftaran",
"url": "\\/daftar",
"icon": "<i class=\\"fa-solid fa-user-plus\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:34:11.000000Z",
"created_at": "2025-07-26T14:21:07.000000Z",
"updated_at": "2025-10-05T20:34:11.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/17/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:34:11',
                'updated_at' => '2025-10-05 20:34:11',
            ),
            221 => 
            array (
                'id' => 222,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '41',
                'changes' => '{
"id": 41,
"title": "Laporan",
"url": "\\/laporan",
"icon": "<i class=\\"fa-regular fa-clipboard\\"><\\/i>",
"caret": "on",
"is_aktif": 1,
"parent_id": null,
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:34:30.000000Z",
"created_at": "2025-10-05T10:36:05.000000Z",
"updated_at": "2025-10-05T20:34:30.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/41/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:34:30',
                'updated_at' => '2025-10-05 20:34:30',
            ),
            222 => 
            array (
                'id' => 223,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => '{
"id": 28,
"title": "Saldo Kas",
"url": "\\/saldo",
"icon": "<i class=\\"fa-solid fa-file-invoice\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:34:40.000000Z",
"created_at": "2025-07-26T14:34:11.000000Z",
"updated_at": "2025-10-05T20:34:40.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/28/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:34:40',
                'updated_at' => '2025-10-05 20:34:40',
            ),
            223 => 
            array (
                'id' => 224,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '45',
                'changes' => '{
"title": {
"from": null,
"to": "Komisariat"
},
"url": {
"from": null,
"to": "\\/master\\/komisariat"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:36:01"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:36:01"
},
"id": {
"from": null,
"to": 45
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:36:01',
                'updated_at' => '2025-10-05 20:36:01',
            ),
            224 => 
            array (
                'id' => 225,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '46',
                'changes' => '{
"title": {
"from": null,
"to": "Organisasi"
},
"url": {
"from": null,
"to": "\\/organisasi"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-sitemap\\"><\\/i>"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:37:11"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:37:11"
},
"id": {
"from": null,
"to": 46
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:37:11',
                'updated_at' => '2025-10-05 20:37:11',
            ),
            225 => 
            array (
                'id' => 226,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:42:17',
                'updated_at' => '2025-10-05 20:42:17',
            ),
            226 => 
            array (
                'id' => 227,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '47',
                'changes' => '{
"title": {
"from": null,
"to": "Kaderisasi"
},
"url": {
"from": null,
"to": "\\/kaderisasi"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-users-viewfinder\\"><\\/i>"
},
"caret": {
"from": null,
"to": "on"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:44:05"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:44:05"
},
"id": {
"from": null,
"to": 47
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:44:05',
                'updated_at' => '2025-10-05 20:44:05',
            ),
            227 => 
            array (
                'id' => 228,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '48',
                'changes' => '{
"title": {
"from": null,
"to": "Data Kader"
},
"url": {
"from": null,
"to": "\\/kaderisasi\\/kader"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "47"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:44:43"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:44:43"
},
"id": {
"from": null,
"to": 48
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:44:43',
                'updated_at' => '2025-10-05 20:44:43',
            ),
            228 => 
            array (
                'id' => 229,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '49',
                'changes' => '{
"title": {
"from": null,
"to": "Struktural"
},
"url": {
"from": null,
"to": "\\/organisasi\\/struktural"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "46"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:45:30"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:45:30"
},
"id": {
"from": null,
"to": 49
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:45:30',
                'updated_at' => '2025-10-05 20:45:30',
            ),
            229 => 
            array (
                'id' => 230,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '50',
                'changes' => '{
"title": {
"from": null,
"to": "Agenda"
},
"url": {
"from": null,
"to": "\\/kaderisasi\\/agenda"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "47"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:46:32"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:46:32"
},
"id": {
"from": null,
"to": 50
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:46:32',
                'updated_at' => '2025-10-05 20:46:32',
            ),
            230 => 
            array (
                'id' => 231,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '51',
                'changes' => '{
"title": {
"from": null,
"to": "Publikasi"
},
"url": {
"from": null,
"to": "\\/publikasi"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-book\\"><\\/i>"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:47:53"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:47:53"
},
"id": {
"from": null,
"to": 51
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:47:53',
                'updated_at' => '2025-10-05 20:47:53',
            ),
            231 => 
            array (
                'id' => 232,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '52',
                'changes' => '{
"title": {
"from": null,
"to": "Artikel"
},
"url": {
"from": null,
"to": "\\/publikasi\\/artikel"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:48:22"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:48:22"
},
"id": {
"from": null,
"to": 52
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:48:22',
                'updated_at' => '2025-10-05 20:48:22',
            ),
            232 => 
            array (
                'id' => 233,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '53',
                'changes' => '{
"title": {
"from": null,
"to": "Galeri"
},
"url": {
"from": null,
"to": "\\/publikasi\\/galeri"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:48:44"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:48:44"
},
"id": {
"from": null,
"to": 53
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:48:44',
                'updated_at' => '2025-10-05 20:48:44',
            ),
            233 => 
            array (
                'id' => 234,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '54',
                'changes' => '{
"title": {
"from": null,
"to": "Laporan"
},
"url": {
"from": null,
"to": "\\/laporan"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-clipboard\\"><\\/i>"
},
"caret": {
"from": null,
"to": "on"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:49:41"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:49:41"
},
"id": {
"from": null,
"to": 54
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:49:41',
                'updated_at' => '2025-10-05 20:49:41',
            ),
            234 => 
            array (
                'id' => 235,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '55',
                'changes' => '{
"title": {
"from": null,
"to": "Kaderisasi"
},
"url": {
"from": null,
"to": "\\/laporan\\/kaderisasi"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "54"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:50:16"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:50:16"
},
"id": {
"from": null,
"to": 55
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:50:16',
                'updated_at' => '2025-10-05 20:50:16',
            ),
            235 => 
            array (
                'id' => 236,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '56',
                'changes' => '{
"title": {
"from": null,
"to": "Agenda"
},
"url": {
"from": null,
"to": "\\/laporan\\/agenda"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "54"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:50:40"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:50:40"
},
"id": {
"from": null,
"to": 56
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:50:40',
                'updated_at' => '2025-10-05 20:50:40',
            ),
            236 => 
            array (
                'id' => 237,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '57',
                'changes' => '{
"title": {
"from": null,
"to": "Publikasi"
},
"url": {
"from": null,
"to": "\\/laporan\\/publikasi"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "54"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:51:04"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:51:04"
},
"id": {
"from": null,
"to": 57
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:51:04',
                'updated_at' => '2025-10-05 20:51:04',
            ),
            237 => 
            array (
                'id' => 238,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:51:28',
                'updated_at' => '2025-10-05 20:51:28',
            ),
            238 => 
            array (
                'id' => 239,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '58',
                'changes' => '{
"title": {
"from": null,
"to": "Rayon"
},
"url": {
"from": null,
"to": "\\/master\\/rayon"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:52:50"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:52:50"
},
"id": {
"from": null,
"to": 58
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:52:50',
                'updated_at' => '2025-10-05 20:52:50',
            ),
            239 => 
            array (
                'id' => 240,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:53:22',
                'updated_at' => '2025-10-05 20:53:22',
            ),
            240 => 
            array (
                'id' => 241,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '59',
                'changes' => '{
"title": {
"from": null,
"to": "Kategori Kegiatan"
},
"url": {
"from": null,
"to": "\\/master\\/category"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:00:50"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:00:50"
},
"id": {
"from": null,
"to": 59
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:00:50',
                'updated_at' => '2025-10-05 21:00:50',
            ),
            241 => 
            array (
                'id' => 242,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:01:14',
                'updated_at' => '2025-10-05 21:01:14',
            ),
            242 => 
            array (
                'id' => 243,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:32:37',
                'updated_at' => '2025-10-05 21:32:37',
            ),
            243 => 
            array (
                'id' => 244,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '1',
                'changes' => '{
"nama_komisariat": {
"from": null,
"to": "Uninus"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "48b6c1a6-b96f-4f7d-9229-6965900af2fb"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:33:32"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:33:32"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:33:32',
                'updated_at' => '2025-10-05 21:33:32',
            ),
            244 => 
            array (
                'id' => 245,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '1',
                'changes' => '{
"kampus": {
"from": null,
"to": "Universitas Islam Nusantara"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T21:33:32.000000Z",
"to": "2025-10-05 21:35:17"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:35:17',
                'updated_at' => '2025-10-05 21:35:17',
            ),
            245 => 
            array (
                'id' => 246,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '2',
                'changes' => '{
"nama_komisariat": {
"from": null,
"to": "Mahbub Djunaidi"
},
"kampus": {
"from": null,
"to": "IWU"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "8e41a6db-14c1-44bd-8ed1-ef93b14acb11"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:35:35"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:35:35"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:35:35',
                'updated_at' => '2025-10-05 21:35:35',
            ),
            246 => 
            array (
                'id' => 247,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '2',
                'changes' => '{
"id": 2,
"uuid": "8e41a6db-14c1-44bd-8ed1-ef93b14acb11",
"nama_komisariat": "Mahbub Djunaidi",
"kampus": "IWU",
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-05T21:36:25.000000Z",
"created_at": "2025-10-05T21:35:35.000000Z",
"updated_at": "2025-10-05T21:36:25.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/2/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:36:26',
                'updated_at' => '2025-10-05 21:36:26',
            ),
            247 => 
            array (
                'id' => 248,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:36:56',
                'updated_at' => '2025-10-05 21:36:56',
            ),
            248 => 
            array (
                'id' => 249,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: Komisariat_/master/komisariat',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/master\\/komisariat"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:37:09',
                'updated_at' => '2025-10-05 21:37:09',
            ),
            249 => 
            array (
                'id' => 250,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:37:47',
                'updated_at' => '2025-10-05 21:37:47',
            ),
            250 => 
            array (
                'id' => 251,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '59',
                'changes' => '{
"url": {
"from": "\\/master\\/category",
"to": "\\/master\\/kategori"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T21:00:50.000000Z",
"to": "2025-10-05 21:40:59"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:40:59',
                'updated_at' => '2025-10-05 21:40:59',
            ),
            251 => 
            array (
                'id' => 252,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '1',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Formal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "41627e2c-d53c-40f8-b93e-214da2bf4806"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:44:02"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:44:02"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:44:02',
                'updated_at' => '2025-10-05 21:44:02',
            ),
            252 => 
            array (
                'id' => 253,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '2',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Formal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "9642892e-39f4-4f5c-9cd5-8b518b38675e"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:44:42"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:44:42"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:44:42',
                'updated_at' => '2025-10-05 21:44:42',
            ),
            253 => 
            array (
                'id' => 254,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "41627e2c-d53c-40f8-b93e-214da2bf4806",
"nama_kategori": "Formal",
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-05T21:45:49.000000Z",
"created_at": "2025-10-05T21:44:02.000000Z",
"updated_at": "2025-10-05T21:45:49.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/1/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:45:49',
                'updated_at' => '2025-10-05 21:45:49',
            ),
            254 => 
            array (
                'id' => 255,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '3',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Non-Formal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "23bb5010-0914-47e4-b168-6364af14986b"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:46:01"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:46:01"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:46:01',
                'updated_at' => '2025-10-05 21:46:01',
            ),
            255 => 
            array (
                'id' => 256,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '4',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Informal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "264b88dd-f3c2-4494-9b6f-e02a64e7503d"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:46:15"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:46:15"
},
"id": {
"from": null,
"to": 4
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:46:15',
                'updated_at' => '2025-10-05 21:46:15',
            ),
            256 => 
            array (
                'id' => 257,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 22:05:59',
                'updated_at' => '2025-10-05 22:05:59',
            ),
            257 => 
            array (
                'id' => 258,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rayon',
                'model_type' => 'Modules\\Master\\Models\\Rayon',
                'model_id' => '1',
                'changes' => '{
"nama_rayon": {
"from": null,
"to": "Teknik"
},
"fakultas": {
"from": null,
"to": "Teknik"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "2febfd28-e00c-4c73-bc8c-dbf469579d81"
},
"updated_at": {
"from": null,
"to": "2025-10-05 22:06:12"
},
"created_at": {
"from": null,
"to": "2025-10-05 22:06:12"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/rayon/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 22:06:12',
                'updated_at' => '2025-10-05 22:06:12',
            ),
            258 => 
            array (
                'id' => 259,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 19:38:25',
                'updated_at' => '2025-10-06 19:38:25',
            ),
            259 => 
            array (
                'id' => 260,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '49',
                'changes' => '{
"is_aktif": {
"from": 1,
"to": "0"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T20:45:30.000000Z",
"to": "2025-10-06 19:38:59"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 19:38:59',
                'updated_at' => '2025-10-06 19:38:59',
            ),
            260 => 
            array (
                'id' => 261,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '46',
                'changes' => '{
"is_aktif": {
"from": 1,
"to": "0"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T20:37:11.000000Z",
"to": "2025-10-06 19:39:09"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 19:39:09',
                'updated_at' => '2025-10-06 19:39:09',
            ),
            261 => 
            array (
                'id' => 262,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '1',
                'changes' => '{
"fullname": {
"from": null,
"to": "Rifqi Munawar Ridwan"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "049ad5fb-99d3-4949-9858-49f4525b9e9a"
},
"updated_at": {
"from": null,
"to": "2025-10-06 20:24:35"
},
"created_at": {
"from": null,
"to": "2025-10-06 20:24:35"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 20:24:36',
                'updated_at' => '2025-10-06 20:24:36',
            ),
            262 => 
            array (
                'id' => 263,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '1',
                'changes' => '{
"title": {
"from": null,
"to": "Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "2ccde2b8-040c-4a7a-a193-2e08645b1ef7"
},
"updated_at": {
"from": null,
"to": "2025-10-06 20:36:38"
},
"created_at": {
"from": null,
"to": "2025-10-06 20:36:38"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 20:36:38',
                'updated_at' => '2025-10-06 20:36:38',
            ),
            263 => 
            array (
                'id' => 264,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:02:59',
                'updated_at' => '2025-10-06 21:02:59',
            ),
            264 => 
            array (
                'id' => 265,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '2',
                'changes' => '{
"fullname": {
"from": null,
"to": "Charles Bowman"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "b4b84c1c-add1-4061-bd23-18c08ff6b03d"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:35:22"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:35:22"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:35:22',
                'updated_at' => '2025-10-06 21:35:22',
            ),
            265 => 
            array (
                'id' => 266,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '60',
                'changes' => '{
"title": {
"from": null,
"to": "Tahun"
},
"url": {
"from": null,
"to": "\\/master\\/tahun"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:47:49"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:47:49"
},
"id": {
"from": null,
"to": 60
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:47:49',
                'updated_at' => '2025-10-06 21:47:49',
            ),
            266 => 
            array (
                'id' => 267,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:48:05',
                'updated_at' => '2025-10-06 21:48:05',
            ),
            267 => 
            array (
                'id' => 268,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:58:38',
                'updated_at' => '2025-10-06 21:58:38',
            ),
            268 => 
            array (
                'id' => 269,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '1',
                'changes' => '{
"tahun": {
"from": null,
"to": "2020"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "cd8365d0-9a39-46ca-8f10-19d9f255e51d"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:58:48"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:58:48"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:58:48',
                'updated_at' => '2025-10-06 21:58:48',
            ),
            269 => 
            array (
                'id' => 270,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '1',
                'changes' => '{
"tahun": {
"from": 2020,
"to": "2019"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-06T21:58:48.000000Z",
"to": "2025-10-06 21:59:01"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:01',
                'updated_at' => '2025-10-06 21:59:01',
            ),
            270 => 
            array (
                'id' => 271,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '2',
                'changes' => '{
"tahun": {
"from": null,
"to": "2020"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "3afd3f37-3f66-43d6-9394-268537b56d09"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:59:07"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:59:07"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:07',
                'updated_at' => '2025-10-06 21:59:07',
            ),
            271 => 
            array (
                'id' => 272,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '3',
                'changes' => '{
"tahun": {
"from": null,
"to": "2021"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "eb7a5439-3c7f-47ec-8543-296912cd8fff"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:59:17"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:59:17"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:17',
                'updated_at' => '2025-10-06 21:59:17',
            ),
            272 => 
            array (
                'id' => 273,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '4',
                'changes' => '{
"tahun": {
"from": null,
"to": "2022"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "883da880-4f41-4f4e-af08-8471ec2632d0"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:59:24"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:59:24"
},
"id": {
"from": null,
"to": 4
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:24',
                'updated_at' => '2025-10-06 21:59:24',
            ),
            273 => 
            array (
                'id' => 274,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '5',
                'changes' => '{
"tahun": {
"from": null,
"to": "2023"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "7f7c7eb6-4ee1-4533-a07c-387cfac8a587"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:59:32"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:59:32"
},
"id": {
"from": null,
"to": 5
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:32',
                'updated_at' => '2025-10-06 21:59:32',
            ),
            274 => 
            array (
                'id' => 275,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '6',
                'changes' => '{
"tahun": {
"from": null,
"to": "2024"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "dd7b3645-aee4-433b-b4bf-419c667de95b"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:59:40"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:59:40"
},
"id": {
"from": null,
"to": 6
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:40',
                'updated_at' => '2025-10-06 21:59:40',
            ),
            275 => 
            array (
                'id' => 276,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '7',
                'changes' => '{
"tahun": {
"from": null,
"to": "2025"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "d31ceb2b-71a4-44f6-a99a-d37e528cfc0b"
},
"updated_at": {
"from": null,
"to": "2025-10-06 21:59:46"
},
"created_at": {
"from": null,
"to": "2025-10-06 21:59:46"
},
"id": {
"from": null,
"to": 7
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:46',
                'updated_at' => '2025-10-06 21:59:46',
            ),
            276 => 
            array (
                'id' => 277,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Tahun',
                'model_type' => 'Modules\\Master\\Models\\Tahun',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "cd8365d0-9a39-46ca-8f10-19d9f255e51d",
"tahun": 2019,
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-10-06T22:18:13.000000Z",
"created_at": "2025-10-06T21:58:48.000000Z",
"updated_at": "2025-10-06T22:18:13.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/master/tahun/1/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 22:18:13',
                'updated_at' => '2025-10-06 22:18:13',
            ),
            277 => 
            array (
                'id' => 278,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 05:11:09',
                'updated_at' => '2025-10-07 05:11:09',
            ),
            278 => 
            array (
                'id' => 279,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 08:29:28',
                'updated_at' => '2025-10-07 08:29:28',
            ),
            279 => 
            array (
                'id' => 280,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rayon',
                'model_type' => 'Modules\\Master\\Models\\Rayon',
                'model_id' => '2',
                'changes' => '{
"nama_rayon": {
"from": null,
"to": "Fikom"
},
"fakultas": {
"from": null,
"to": "Ilmu Komunikasi"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "7a80475f-fc56-4d48-a58b-65297237a7bf"
},
"updated_at": {
"from": null,
"to": "2025-10-07 08:30:38"
},
"created_at": {
"from": null,
"to": "2025-10-07 08:30:38"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/rayon/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 08:30:38',
                'updated_at' => '2025-10-07 08:30:38',
            ),
            280 => 
            array (
                'id' => 281,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '61',
                'changes' => '{
"title": {
"from": null,
"to": "Status Lembaga"
},
"url": {
"from": null,
"to": "\\/master\\/status_lembaga"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-07 08:51:50"
},
"created_at": {
"from": null,
"to": "2025-10-07 08:51:50"
},
"id": {
"from": null,
"to": 61
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 08:51:50',
                'updated_at' => '2025-10-07 08:51:50',
            ),
            281 => 
            array (
                'id' => 282,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"role_name": {
"from": "IT PMII Cabang",
"to": "Team IT PMII"
},
"updated_at": {
"from": "2025-10-05T10:19:13.000000Z",
"to": "2025-10-07 08:52:09"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/roles/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 08:52:09',
                'updated_at' => '2025-10-07 08:52:09',
            ),
            282 => 
            array (
                'id' => 283,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 08:52:21',
                'updated_at' => '2025-10-07 08:52:21',
            ),
            283 => 
            array (
                'id' => 284,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah StatusLembaga',
                'model_type' => 'Modules\\Master\\Models\\StatusLembaga',
                'model_id' => '1',
                'changes' => '{
"status": {
"from": null,
"to": "Definitif"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "33b0fc9b-60f4-4b7f-8a89-cd29c729008f"
},
"updated_at": {
"from": null,
"to": "2025-10-07 09:02:23"
},
"created_at": {
"from": null,
"to": "2025-10-07 09:02:23"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/status_lembaga/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:02:24',
                'updated_at' => '2025-10-07 09:02:24',
            ),
            284 => 
            array (
                'id' => 285,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah StatusLembaga',
                'model_type' => 'Modules\\Master\\Models\\StatusLembaga',
                'model_id' => '2',
                'changes' => '{
"status": {
"from": null,
"to": "Persiapan"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "1beae589-a641-48e5-ae0a-74f6a3279370"
},
"updated_at": {
"from": null,
"to": "2025-10-07 09:02:38"
},
"created_at": {
"from": null,
"to": "2025-10-07 09:02:38"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/status_lembaga/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:02:38',
                'updated_at' => '2025-10-07 09:02:38',
            ),
            285 => 
            array (
                'id' => 286,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah StatusLembaga',
                'model_type' => 'Modules\\Master\\Models\\StatusLembaga',
                'model_id' => '3',
                'changes' => '{
"status": {
"from": null,
"to": "Penggagas"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "6886aa9c-7581-4e87-b878-bd10e13a6435"
},
"updated_at": {
"from": null,
"to": "2025-10-07 09:02:47"
},
"created_at": {
"from": null,
"to": "2025-10-07 09:02:47"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/status_lembaga/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:02:47',
                'updated_at' => '2025-10-07 09:02:47',
            ),
            286 => 
            array (
                'id' => 287,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:10:40',
                'updated_at' => '2025-10-07 09:10:40',
            ),
            287 => 
            array (
                'id' => 288,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:10:52',
                'updated_at' => '2025-10-07 09:10:52',
            ),
            288 => 
            array (
                'id' => 289,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Rayon',
                'model_type' => 'Modules\\Master\\Models\\Rayon',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T22:06:12.000000Z",
"to": "2025-10-07 09:13:29"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/rayon/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:13:29',
                'updated_at' => '2025-10-07 09:13:29',
            ),
            289 => 
            array (
                'id' => 290,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Rayon',
                'model_type' => 'Modules\\Master\\Models\\Rayon',
                'model_id' => '1',
                'changes' => '{
"status_lembaga_id": {
"from": null,
"to": "1"
},
"updated_at": {
"from": "2025-10-07T09:13:29.000000Z",
"to": "2025-10-07 09:16:23"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/rayon/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:16:23',
                'updated_at' => '2025-10-07 09:16:23',
            ),
            290 => 
            array (
                'id' => 291,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Rayon',
                'model_type' => 'Modules\\Master\\Models\\Rayon',
                'model_id' => '2',
                'changes' => '{
"status_lembaga_id": {
"from": null,
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-07T08:30:38.000000Z",
"to": "2025-10-07 09:16:30"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/rayon/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:16:30',
                'updated_at' => '2025-10-07 09:16:30',
            ),
            291 => 
            array (
                'id' => 292,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '1',
                'changes' => '{
"status_lembaga_id": {
"from": null,
"to": "1"
},
"updated_at": {
"from": "2025-10-05T21:35:17.000000Z",
"to": "2025-10-07 09:16:41"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:16:41',
                'updated_at' => '2025-10-07 09:16:41',
            ),
            292 => 
            array (
                'id' => 293,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '3',
                'changes' => '{
"fullname": {
"from": null,
"to": "Jesse Harrison"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": "1"
},
"level_kaderisasi_id": {
"from": null,
"to": "5"
},
"nim_nik": {
"from": null,
"to": "Tempore quasi aliqu"
},
"jk": {
"from": null,
"to": "L"
},
"tempat_lahir": {
"from": null,
"to": "Qui ipsam accusantiu"
},
"tgl_lahir": {
"from": null,
"to": "2011-09-11"
},
"alamat": {
"from": null,
"to": "Dolor atque praesent"
},
"sma": {
"from": null,
"to": "Anim nulla sint et u"
},
"thn_lulus_sma": {
"from": null,
"to": "88"
},
"thn_masuk": {
"from": null,
"to": "2020"
},
"thn_mapaba": {
"from": null,
"to": "2022"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "08140739-73d3-41cf-b974-240cf5f01710"
},
"updated_at": {
"from": null,
"to": "2025-10-07 09:21:23"
},
"created_at": {
"from": null,
"to": "2025-10-07 09:21:23"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:21:23',
                'updated_at' => '2025-10-07 09:21:23',
            ),
            293 => 
            array (
                'id' => 294,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '3',
                'changes' => '{
"nim_nik": {
"from": "Tempore quasi aliqu",
"to": "9090909090"
},
"thn_lulus_sma": {
"from": "88",
"to": "2020"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-07T09:21:23.000000Z",
"to": "2025-10-07 09:24:09"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:24:09',
                'updated_at' => '2025-10-07 09:24:09',
            ),
            294 => 
            array (
                'id' => 295,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '3',
                'changes' => '{
"id": 3,
"uuid": "08140739-73d3-41cf-b974-240cf5f01710",
"fullname": "Jesse Harrison",
"komisariat_id": 1,
"rayon_id": 1,
"user_id": null,
"level_kaderisasi_id": 5,
"nim_nik": "9090909090",
"jk": "L",
"tempat_lahir": "Qui ipsam accusantiu",
"tgl_lahir": "2011-09-11",
"alamat": "Dolor atque praesent",
"sma": "Anim nulla sint et u",
"thn_lulus_sma": "2020",
"thn_masuk": "2020",
"thn_mapaba": "2022",
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:33:24.000000Z",
"created_at": "2025-10-07T09:21:23.000000Z",
"updated_at": "2025-10-07T09:33:24.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/3/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:33:25',
                'updated_at' => '2025-10-07 09:33:25',
            ),
            295 => 
            array (
                'id' => 296,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '2',
                'changes' => '{
"id": 2,
"uuid": "b4b84c1c-add1-4061-bd23-18c08ff6b03d",
"fullname": "Charles Bowman",
"komisariat_id": null,
"rayon_id": null,
"user_id": null,
"level_kaderisasi_id": null,
"nim_nik": null,
"jk": null,
"tempat_lahir": null,
"tgl_lahir": null,
"alamat": null,
"sma": null,
"thn_lulus_sma": null,
"thn_masuk": null,
"thn_mapaba": null,
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:33:29.000000Z",
"created_at": "2025-10-06T21:35:22.000000Z",
"updated_at": "2025-10-07T09:33:29.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/2/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:33:29',
                'updated_at' => '2025-10-07 09:33:29',
            ),
            296 => 
            array (
                'id' => 297,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '5',
                'changes' => '{
"fullname": {
"from": null,
"to": "Delaisa Lisyami"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": "1"
},
"level_kaderisasi_id": {
"from": null,
"to": "3"
},
"nim_nik": {
"from": null,
"to": "5057975863456215"
},
"jk": {
"from": null,
"to": "P"
},
"tempat_lahir": {
"from": null,
"to": "Soluta quis obcaecat"
},
"tgl_lahir": {
"from": null,
"to": "1998-10-20"
},
"alamat": {
"from": null,
"to": "Soluta doloremque en"
},
"sma": {
"from": null,
"to": "Alias quia dolorem i"
},
"thn_lulus_sma": {
"from": null,
"to": "2020"
},
"thn_masuk": {
"from": null,
"to": "2022"
},
"thn_mapaba": {
"from": null,
"to": "2020"
},
"user_id": {
"from": null,
"to": 6
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "d35c28a6-4ded-43e8-95b5-a0f350698831"
},
"updated_at": {
"from": null,
"to": "2025-10-07 09:41:09"
},
"created_at": {
"from": null,
"to": "2025-10-07 09:41:09"
},
"id": {
"from": null,
"to": 5
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:41:09',
                'updated_at' => '2025-10-07 09:41:09',
            ),
            297 => 
            array (
                'id' => 298,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '7',
                'changes' => '{
"fullname": {
"from": null,
"to": "Talon Petersen"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": "1"
},
"level_kaderisasi_id": {
"from": null,
"to": "4"
},
"nim_nik": {
"from": null,
"to": "53537364538927465"
},
"jk": {
"from": null,
"to": "L"
},
"tempat_lahir": {
"from": null,
"to": "Esse et quis aut lab"
},
"tgl_lahir": {
"from": null,
"to": "2015-06-03"
},
"alamat": {
"from": null,
"to": "Cum est soluta itaqu"
},
"sma": {
"from": null,
"to": "Hic quae earum qui n"
},
"thn_lulus_sma": {
"from": null,
"to": "2020"
},
"thn_masuk": {
"from": null,
"to": "2023"
},
"thn_mapaba": {
"from": null,
"to": "2020"
},
"user_id": {
"from": null,
"to": 7
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "e2fdd8c8-1b23-495b-adc7-ec3d6a924013"
},
"updated_at": {
"from": null,
"to": "2025-10-07 09:49:23"
},
"created_at": {
"from": null,
"to": "2025-10-07 09:49:23"
},
"id": {
"from": null,
"to": 7
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:49:23',
                'updated_at' => '2025-10-07 09:49:23',
            ),
            298 => 
            array (
                'id' => 299,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '5',
                'changes' => '{
"id": 5,
"uuid": "d35c28a6-4ded-43e8-95b5-a0f350698831",
"fullname": "Delaisa Lisyami",
"komisariat_id": 1,
"rayon_id": 1,
"user_id": 6,
"level_kaderisasi_id": 3,
"nim_nik": "5057975863456215",
"jk": "P",
"tempat_lahir": "Soluta quis obcaecat",
"tgl_lahir": "1998-10-20",
"alamat": "Soluta doloremque en",
"sma": "Alias quia dolorem i",
"thn_lulus_sma": "2020",
"thn_masuk": "2022",
"thn_mapaba": "2020",
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:53:37.000000Z",
"created_at": "2025-10-07T09:41:09.000000Z",
"updated_at": "2025-10-07T09:53:37.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/5/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:53:37',
                'updated_at' => '2025-10-07 09:53:37',
            ),
            299 => 
            array (
                'id' => 300,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '4',
                'changes' => '{
"id": 4,
"uuid": "dde1d6d6-d677-4245-a90f-1a2857c21b7e",
"fullname": "Delaisa Lisyami",
"komisariat_id": 1,
"rayon_id": 1,
"user_id": 6,
"level_kaderisasi_id": 3,
"nim_nik": "5057975863456215",
"jk": "P",
"tempat_lahir": "Soluta quis obcaecat",
"tgl_lahir": "1998-10-20",
"alamat": "Soluta doloremque en",
"sma": "Alias quia dolorem i",
"thn_lulus_sma": "2020",
"thn_masuk": "2022",
"thn_mapaba": "2020",
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:53:43.000000Z",
"created_at": "2025-10-07T09:41:09.000000Z",
"updated_at": "2025-10-07T09:53:43.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/4/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:53:43',
                'updated_at' => '2025-10-07 09:53:43',
            ),
            300 => 
            array (
                'id' => 301,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '7',
                'changes' => '{
"id": 7,
"uuid": "e2fdd8c8-1b23-495b-adc7-ec3d6a924013",
"fullname": "Talon Petersen",
"komisariat_id": 1,
"rayon_id": 1,
"user_id": 7,
"level_kaderisasi_id": 4,
"nim_nik": "53537364538927465",
"jk": "L",
"tempat_lahir": "Esse et quis aut lab",
"tgl_lahir": "2015-06-03",
"alamat": "Cum est soluta itaqu",
"sma": "Hic quae earum qui n",
"thn_lulus_sma": "2020",
"thn_masuk": "2023",
"thn_mapaba": "2020",
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:53:46.000000Z",
"created_at": "2025-10-07T09:49:23.000000Z",
"updated_at": "2025-10-07T09:53:46.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/7/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:53:46',
                'updated_at' => '2025-10-07 09:53:46',
            ),
            301 => 
            array (
                'id' => 302,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '6',
                'changes' => '{
"id": 6,
"uuid": "cc06c876-53d7-4c6c-88de-a72e010bd5fc",
"fullname": "Talon Petersen",
"komisariat_id": 1,
"rayon_id": 1,
"user_id": 7,
"level_kaderisasi_id": 4,
"nim_nik": "53537364538927465",
"jk": "L",
"tempat_lahir": "Esse et quis aut lab",
"tgl_lahir": "2015-06-03",
"alamat": "Cum est soluta itaqu",
"sma": "Hic quae earum qui n",
"thn_lulus_sma": "2020",
"thn_masuk": "2023",
"thn_mapaba": "2020",
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:53:49.000000Z",
"created_at": "2025-10-07T09:49:23.000000Z",
"updated_at": "2025-10-07T09:53:49.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/6/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:53:49',
                'updated_at' => '2025-10-07 09:53:49',
            ),
            302 => 
            array (
                'id' => 303,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '6',
                'changes' => '{
"id": 6,
"name": "Delaisa Lisyami",
"username": "5057975863456215",
"role_id": 2,
"img": "profile-default.jpg",
"email": "delaisalisyami@pmii.com",
"email_verified_at": null,
"password": "$2y$12$pCSqU8RHT6QciuZ0.lBh..0EOtRBBxWe3QicaJ9kjGj6Cr2HF7wSm",
"remember_token": null,
"created_by": "unknown",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:54:06.000000Z",
"created_at": "2025-10-07T09:41:09.000000Z",
"updated_at": "2025-10-07T09:54:06.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/users/data/6/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:54:06',
                'updated_at' => '2025-10-07 09:54:06',
            ),
            303 => 
            array (
                'id' => 304,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '7',
                'changes' => '{
"id": 7,
"name": "Talon Petersen",
"username": "53537364538927465",
"role_id": 2,
"img": "profile-default.jpg",
"email": "talonpetersen@pmii.com",
"email_verified_at": null,
"password": "$2y$12$hf\\/CW3gYB1XKVaSDTT60K.op.hEc3X2Y6WiKR5Z.ERvQUt0Qw3njm",
"remember_token": null,
"created_by": "unknown",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-07T09:54:13.000000Z",
"created_at": "2025-10-07T09:49:23.000000Z",
"updated_at": "2025-10-07T09:54:13.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/users/data/7/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:54:13',
                'updated_at' => '2025-10-07 09:54:13',
            ),
            304 => 
            array (
                'id' => 305,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '9',
                'changes' => '{
"fullname": {
"from": null,
"to": "Kai Cerdas"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": "2"
},
"level_kaderisasi_id": {
"from": null,
"to": "4"
},
"nim_nik": {
"from": null,
"to": "116754362876542"
},
"jk": {
"from": null,
"to": "L"
},
"tempat_lahir": {
"from": null,
"to": "Necessitatibus est"
},
"tgl_lahir": {
"from": null,
"to": "1996-03-26"
},
"alamat": {
"from": null,
"to": "Voluptas voluptate c"
},
"sma": {
"from": null,
"to": "Voluptatem occaecat"
},
"thn_lulus_sma": {
"from": null,
"to": "3332"
},
"thn_masuk": {
"from": null,
"to": "2025"
},
"thn_mapaba": {
"from": null,
"to": "2020"
},
"user_id": {
"from": null,
"to": 8
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "f54063ee-0c7d-4630-8d02-e259076298ec"
},
"updated_at": {
"from": null,
"to": "2025-10-07 09:54:55"
},
"created_at": {
"from": null,
"to": "2025-10-07 09:54:55"
},
"id": {
"from": null,
"to": 9
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:54:55',
                'updated_at' => '2025-10-07 09:54:55',
            ),
            305 => 
            array (
                'id' => 306,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '11',
                'changes' => '{
"fullname": {
"from": null,
"to": "Kiara Tolol"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": "1"
},
"level_kaderisasi_id": {
"from": null,
"to": "5"
},
"nim_nik": {
"from": null,
"to": "624321111111"
},
"jk": {
"from": null,
"to": "P"
},
"tempat_lahir": {
"from": null,
"to": "Ea ratione fugit qu"
},
"tgl_lahir": {
"from": null,
"to": "1998-03-15"
},
"alamat": {
"from": null,
"to": "Praesentium exercita"
},
"sma": {
"from": null,
"to": "Voluptatem maxime su"
},
"thn_lulus_sma": {
"from": null,
"to": "5521"
},
"thn_masuk": {
"from": null,
"to": "2024"
},
"thn_mapaba": {
"from": null,
"to": "2021"
},
"user_id": {
"from": null,
"to": 10
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "34ee9a35-2ed1-45f5-b9ae-753a09b42d60"
},
"updated_at": {
"from": null,
"to": "2025-10-07 10:02:06"
},
"created_at": {
"from": null,
"to": "2025-10-07 10:02:06"
},
"id": {
"from": null,
"to": 11
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:02:06',
                'updated_at' => '2025-10-07 10:02:06',
            ),
            306 => 
            array (
                'id' => 307,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '13',
                'changes' => '{
"fullname": {
"from": null,
"to": "loura"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": "2"
},
"level_kaderisasi_id": {
"from": null,
"to": "5"
},
"nim_nik": {
"from": null,
"to": "1111111111"
},
"jk": {
"from": null,
"to": "L"
},
"tempat_lahir": {
"from": null,
"to": "Magna suscipit aut n"
},
"tgl_lahir": {
"from": null,
"to": "2012-04-19"
},
"alamat": {
"from": null,
"to": "Accusamus non labore"
},
"sma": {
"from": null,
"to": "Natus dolores et omn"
},
"thn_lulus_sma": {
"from": null,
"to": "6221"
},
"thn_masuk": {
"from": null,
"to": "2024"
},
"thn_mapaba": {
"from": null,
"to": "2022"
},
"user_id": {
"from": null,
"to": 12
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "6ef3b0f5-19e0-4b88-910d-1775effb9b58"
},
"updated_at": {
"from": null,
"to": "2025-10-07 10:05:03"
},
"created_at": {
"from": null,
"to": "2025-10-07 10:05:03"
},
"id": {
"from": null,
"to": 13
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:05:03',
                'updated_at' => '2025-10-07 10:05:03',
            ),
            307 => 
            array (
                'id' => 308,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '14',
                'changes' => '{
"fullname": {
"from": null,
"to": "lira"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": "1"
},
"level_kaderisasi_id": {
"from": null,
"to": "3"
},
"nim_nik": {
"from": null,
"to": "11111111111"
},
"jk": {
"from": null,
"to": "L"
},
"tempat_lahir": {
"from": null,
"to": "Nemo tempore culpa"
},
"tgl_lahir": {
"from": null,
"to": "2018-07-16"
},
"alamat": {
"from": null,
"to": "Reiciendis est ex ex"
},
"sma": {
"from": null,
"to": "Dolorum qui pariatur"
},
"thn_lulus_sma": {
"from": null,
"to": "3611"
},
"thn_masuk": {
"from": null,
"to": "2025"
},
"thn_mapaba": {
"from": null,
"to": "2025"
},
"user_id": {
"from": null,
"to": 13
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "687a07e6-55bb-4dea-b190-2a8bab22e3cf"
},
"updated_at": {
"from": null,
"to": "2025-10-07 10:05:28"
},
"created_at": {
"from": null,
"to": "2025-10-07 10:05:28"
},
"id": {
"from": null,
"to": 14
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:05:28',
                'updated_at' => '2025-10-07 10:05:28',
            ),
            308 => 
            array (
                'id' => 309,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:05:43',
                'updated_at' => '2025-10-07 10:05:43',
            ),
            309 => 
            array (
                'id' => 310,
                'user_id' => 12,
                'username' => '1111111111',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:05:47',
                'updated_at' => '2025-10-07 10:05:47',
            ),
            310 => 
            array (
                'id' => 311,
                'user_id' => 12,
                'username' => '1111111111',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Role Management_/settings/role',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/role"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:06:43',
                'updated_at' => '2025-10-07 10:06:43',
            ),
            311 => 
            array (
                'id' => 312,
                'user_id' => 12,
                'username' => '1111111111',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:06:49',
                'updated_at' => '2025-10-07 10:06:49',
            ),
            312 => 
            array (
                'id' => 313,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:06:53',
                'updated_at' => '2025-10-07 10:06:53',
            ),
            313 => 
            array (
                'id' => 314,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/2/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:07:39',
                'updated_at' => '2025-10-07 10:07:39',
            ),
            314 => 
            array (
                'id' => 315,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '3',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:04:17.000000Z",
"to": "2025-10-07 10:07:50"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/roles/3/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:07:50',
                'updated_at' => '2025-10-07 10:07:50',
            ),
            315 => 
            array (
                'id' => 316,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/4/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:07:57',
                'updated_at' => '2025-10-07 10:07:57',
            ),
            316 => 
            array (
                'id' => 317,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '5',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:04:47.000000Z",
"to": "2025-10-07 10:08:04"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/roles/5/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:08:04',
                'updated_at' => '2025-10-07 10:08:04',
            ),
            317 => 
            array (
                'id' => 318,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:08:14',
                'updated_at' => '2025-10-07 10:08:14',
            ),
            318 => 
            array (
                'id' => 319,
                'user_id' => 12,
                'username' => '1111111111',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:08:17',
                'updated_at' => '2025-10-07 10:08:17',
            ),
            319 => 
            array (
                'id' => 320,
                'user_id' => 12,
                'username' => '1111111111',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: Data Kader_/kaderisasi/kader',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/kaderisasi\\/kader"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:08:48',
                'updated_at' => '2025-10-07 10:08:48',
            ),
            320 => 
            array (
                'id' => 321,
                'user_id' => 12,
                'username' => '1111111111',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: Data Kader_/kaderisasi/kader',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/kaderisasi\\/kader"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:08:54',
                'updated_at' => '2025-10-07 10:08:54',
            ),
            321 => 
            array (
                'id' => 322,
                'user_id' => 12,
                'username' => '1111111111',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:08:59',
                'updated_at' => '2025-10-07 10:08:59',
            ),
            322 => 
            array (
                'id' => 323,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:09:04',
                'updated_at' => '2025-10-07 10:09:04',
            ),
            323 => 
            array (
                'id' => 324,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 12:34:16',
                'updated_at' => '2025-10-07 12:34:16',
            ),
            324 => 
            array (
                'id' => 325,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '23',
                'changes' => '{
"fullname": {
"from": "Ikmal Mujtabaa",
"to": "Ikmal Mujtabaa"
},
"level_kaderisasi_id": {
"from": "3",
"to": "3"
},
"updated_by": {
"from": "rifqi",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-07T12:55:03.000000Z",
"to": "2025-10-07 12:55:03"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 12:55:03',
                'updated_at' => '2025-10-07 12:55:03',
            ),
            325 => 
            array (
                'id' => 326,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '30',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:10',
                'updated_at' => '2025-10-07 14:13:10',
            ),
            326 => 
            array (
                'id' => 327,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '31',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:10',
                'updated_at' => '2025-10-07 14:13:10',
            ),
            327 => 
            array (
                'id' => 328,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '32',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:11',
                'updated_at' => '2025-10-07 14:13:11',
            ),
            328 => 
            array (
                'id' => 329,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '33',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:11',
                'updated_at' => '2025-10-07 14:13:11',
            ),
            329 => 
            array (
                'id' => 330,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '34',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:11',
                'updated_at' => '2025-10-07 14:13:11',
            ),
            330 => 
            array (
                'id' => 331,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '35',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:12',
                'updated_at' => '2025-10-07 14:13:12',
            ),
            331 => 
            array (
                'id' => 332,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '36',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:12',
                'updated_at' => '2025-10-07 14:13:12',
            ),
            332 => 
            array (
                'id' => 333,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '37',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:12',
                'updated_at' => '2025-10-07 14:13:12',
            ),
            333 => 
            array (
                'id' => 334,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '38',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:13',
                'updated_at' => '2025-10-07 14:13:13',
            ),
            334 => 
            array (
                'id' => 335,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '39',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:13',
                'updated_at' => '2025-10-07 14:13:13',
            ),
            335 => 
            array (
                'id' => 336,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '40',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:14',
                'updated_at' => '2025-10-07 14:13:14',
            ),
            336 => 
            array (
                'id' => 337,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '41',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:14',
                'updated_at' => '2025-10-07 14:13:14',
            ),
            337 => 
            array (
                'id' => 338,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '42',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:13:14',
                'updated_at' => '2025-10-07 14:13:14',
            ),
            338 => 
            array (
                'id' => 339,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '43',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:15:32',
                'updated_at' => '2025-10-07 14:15:32',
            ),
            339 => 
            array (
                'id' => 340,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '44',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:15:32',
                'updated_at' => '2025-10-07 14:15:32',
            ),
            340 => 
            array (
                'id' => 341,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Import Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '45',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/import/excel',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:16:23',
                'updated_at' => '2025-10-07 14:16:23',
            ),
            341 => 
            array (
                'id' => 342,
                'user_id' => 39,
                'username' => '40037006231004',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:21:53',
                'updated_at' => '2025-10-07 14:21:53',
            ),
            342 => 
            array (
                'id' => 343,
                'user_id' => 39,
                'username' => '40037006231004',
                'activity' => 'Update Profile User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '39',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/profile/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 14:22:43',
                'updated_at' => '2025-10-07 14:22:43',
            ),
            343 => 
            array (
                'id' => 344,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 06:41:44',
                'updated_at' => '2025-10-08 06:41:44',
            ),
            344 => 
            array (
                'id' => 345,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '3',
                'changes' => '{
"nama_komisariat": {
"from": null,
"to": "Algoritmi"
},
"kampus": {
"from": null,
"to": "STMIK Amik Bandung"
},
"status_lembaga_id": {
"from": null,
"to": "1"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "31a89da7-409c-40b0-854a-43e3233acb46"
},
"updated_at": {
"from": null,
"to": "2025-10-08 06:59:06"
},
"created_at": {
"from": null,
"to": "2025-10-08 06:59:06"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 06:59:06',
                'updated_at' => '2025-10-08 06:59:06',
            ),
            345 => 
            array (
                'id' => 346,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rayon',
                'model_type' => 'Modules\\Master\\Models\\Rayon',
                'model_id' => '3',
                'changes' => '{
"nama_rayon": {
"from": null,
"to": "Teknik"
},
"fakultas": {
"from": null,
"to": "Ilmu Komunikasi"
},
"komisariat_id": {
"from": null,
"to": "3"
},
"status_lembaga_id": {
"from": null,
"to": "1"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "95d5230f-6959-4c40-ab85-603cf024ea1e"
},
"updated_at": {
"from": null,
"to": "2025-10-08 06:59:52"
},
"created_at": {
"from": null,
"to": "2025-10-08 06:59:52"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/rayon/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 06:59:52',
                'updated_at' => '2025-10-08 06:59:52',
            ),
            346 => 
            array (
                'id' => 347,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/5/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:22:11',
                'updated_at' => '2025-10-08 07:22:11',
            ),
            347 => 
            array (
                'id' => 348,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/4/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:23:44',
                'updated_at' => '2025-10-08 07:23:44',
            ),
            348 => 
            array (
                'id' => 349,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/5/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:25:29',
                'updated_at' => '2025-10-08 07:25:29',
            ),
            349 => 
            array (
                'id' => 350,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/3/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:26:20',
                'updated_at' => '2025-10-08 07:26:20',
            ),
            350 => 
            array (
                'id' => 351,
                'user_id' => 5,
                'username' => 'riki123',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:26:54',
                'updated_at' => '2025-10-08 07:26:54',
            ),
            351 => 
            array (
                'id' => 352,
                'user_id' => 5,
                'username' => 'riki123',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: Menu Management_/settings/menu',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/menu"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:27:16',
                'updated_at' => '2025-10-08 07:27:16',
            ),
            352 => 
            array (
                'id' => 353,
                'user_id' => 5,
                'username' => 'riki123',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:29:08',
                'updated_at' => '2025-10-08 07:29:08',
            ),
            353 => 
            array (
                'id' => 354,
                'user_id' => 5,
                'username' => 'riki123',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 07:31:07',
                'updated_at' => '2025-10-08 07:31:07',
            ),
            354 => 
            array (
                'id' => 355,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 18:53:57',
                'updated_at' => '2025-10-09 18:53:57',
            ),
            355 => 
            array (
                'id' => 356,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 19:53:47',
                'updated_at' => '2025-10-09 19:53:47',
            ),
            356 => 
            array (
                'id' => 357,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '2',
                'changes' => '{
"title": {
"from": null,
"to": "aaa"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "56a7628c-d124-4630-96b8-969cbd257e10"
},
"updated_at": {
"from": null,
"to": "2025-10-09 20:28:13"
},
"created_at": {
"from": null,
"to": "2025-10-09 20:28:13"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:28:13',
                'updated_at' => '2025-10-09 20:28:13',
            ),
            357 => 
            array (
                'id' => 358,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '3',
                'changes' => '{
"title": {
"from": null,
"to": "sss"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "b77275e0-10d2-448d-a0e1-0766f7cdbb91"
},
"updated_at": {
"from": null,
"to": "2025-10-09 20:33:01"
},
"created_at": {
"from": null,
"to": "2025-10-09 20:33:01"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:33:01',
                'updated_at' => '2025-10-09 20:33:01',
            ),
            358 => 
            array (
                'id' => 359,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '4',
                'changes' => '{
"title": {
"from": null,
"to": "fff"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "732b7e6f-5d84-410c-bd65-11bd3dc0fff9"
},
"updated_at": {
"from": null,
"to": "2025-10-09 20:33:38"
},
"created_at": {
"from": null,
"to": "2025-10-09 20:33:38"
},
"id": {
"from": null,
"to": 4
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:33:38',
                'updated_at' => '2025-10-09 20:33:38',
            ),
            359 => 
            array (
                'id' => 360,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '4',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-09T13:33:38.000000Z",
"to": "2025-10-09 20:34:05"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:34:05',
                'updated_at' => '2025-10-09 20:34:05',
            ),
            360 => 
            array (
                'id' => 361,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:45:13',
                'updated_at' => '2025-10-09 20:45:13',
            ),
            361 => 
            array (
                'id' => 362,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "2ccde2b8-040c-4a7a-a193-2e08645b1ef7",
"title": "Mapaba",
"cabang": "PMII Cabang Kota Bandung",
"komisariat_id": null,
"rayon_id": null,
"kategori_agenda_id": null,
"sc_id": null,
"oc_id": null,
"dateTime": null,
"tempat": null,
"tingkat": null,
"status_terlaksana": "Belum Terlaksana",
"jumlah_peserta": null,
"peserta": null,
"evaluasi": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-09T13:49:47.000000Z",
"created_at": "2025-10-06T13:36:38.000000Z",
"updated_at": "2025-10-09T13:49:47.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/1/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:49:47',
                'updated_at' => '2025-10-09 20:49:47',
            ),
            362 => 
            array (
                'id' => 363,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '2',
                'changes' => '{
"id": 2,
"uuid": "56a7628c-d124-4630-96b8-969cbd257e10",
"title": "aaa",
"cabang": "PMII Cabang Kota Bandung",
"komisariat_id": null,
"rayon_id": null,
"kategori_agenda_id": null,
"sc_id": null,
"oc_id": null,
"dateTime": null,
"tempat": null,
"tingkat": null,
"status_terlaksana": "Belum Terlaksana",
"jumlah_peserta": null,
"peserta": null,
"evaluasi": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-09T13:49:51.000000Z",
"created_at": "2025-10-09T13:28:13.000000Z",
"updated_at": "2025-10-09T13:49:51.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/2/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:49:51',
                'updated_at' => '2025-10-09 20:49:51',
            ),
            363 => 
            array (
                'id' => 364,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '3',
                'changes' => '{
"id": 3,
"uuid": "b77275e0-10d2-448d-a0e1-0766f7cdbb91",
"title": "sss",
"cabang": "PMII Cabang Kota Bandung",
"komisariat_id": null,
"rayon_id": null,
"kategori_agenda_id": null,
"sc_id": null,
"oc_id": null,
"dateTime": null,
"tempat": null,
"tingkat": null,
"status_terlaksana": "Belum Terlaksana",
"jumlah_peserta": null,
"peserta": null,
"evaluasi": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-09T13:49:54.000000Z",
"created_at": "2025-10-09T13:33:01.000000Z",
"updated_at": "2025-10-09T13:49:54.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/3/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:49:54',
                'updated_at' => '2025-10-09 20:49:54',
            ),
            364 => 
            array (
                'id' => 365,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '4',
                'changes' => '{
"id": 4,
"uuid": "732b7e6f-5d84-410c-bd65-11bd3dc0fff9",
"title": "fff",
"cabang": "PMII Cabang Kota Bandung",
"komisariat_id": null,
"rayon_id": null,
"kategori_agenda_id": null,
"sc_id": null,
"oc_id": null,
"dateTime": null,
"tempat": null,
"tingkat": null,
"status_terlaksana": "Belum Terlaksana",
"jumlah_peserta": null,
"peserta": null,
"evaluasi": null,
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-10-09T13:49:58.000000Z",
"created_at": "2025-10-09T13:33:38.000000Z",
"updated_at": "2025-10-09T13:49:58.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/4/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:49:58',
                'updated_at' => '2025-10-09 20:49:58',
            ),
            365 => 
            array (
                'id' => 366,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '5',
                'changes' => '{
"title": {
"from": null,
"to": "Pelantikan Rayon"
},
"komisariat_id": {
"from": null,
"to": null
},
"rayon_id": {
"from": null,
"to": "1"
},
"kategori_agenda_id": {
"from": null,
"to": "2"
},
"sc_id": {
"from": null,
"to": "13"
},
"oc_id": {
"from": null,
"to": "14"
},
"dateTime": {
"from": null,
"to": "2025-10-10T20:50"
},
"tempat": {
"from": null,
"to": "PCNU"
},
"tingkat": {
"from": null,
"to": "rayon"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "4d819605-6f9b-4f00-b140-25a79e0711a4"
},
"updated_at": {
"from": null,
"to": "2025-10-09 20:50:22"
},
"created_at": {
"from": null,
"to": "2025-10-09 20:50:22"
},
"id": {
"from": null,
"to": 5
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:50:22',
                'updated_at' => '2025-10-09 20:50:22',
            ),
            366 => 
            array (
                'id' => 367,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '5',
                'changes' => '{
"title": {
"from": "Pelantikan Rayon",
"to": "Pelantikan Rayon Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-09T13:50:22.000000Z",
"to": "2025-10-09 20:59:52"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:59:52',
                'updated_at' => '2025-10-09 20:59:52',
            ),
            367 => 
            array (
                'id' => 368,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '5',
                'changes' => '{
"title": {
"from": "Pelantikan Rayon Update",
"to": "Pelantikan Rayon Teknik"
},
"updated_at": {
"from": "2025-10-09T13:59:52.000000Z",
"to": "2025-10-09 20:59:59"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 20:59:59',
                'updated_at' => '2025-10-09 20:59:59',
            ),
            368 => 
            array (
                'id' => 369,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '5',
                'changes' => '{
"status_terlaksana": {
"from": "Belum Terlaksana",
"to": "Terlaksana"
},
"jumlah_peserta": {
"from": null,
"to": "10"
},
"evaluasi": {
"from": null,
"to": "wwwwwwwwwwwwwwwwww"
},
"updated_at": {
"from": "2025-10-09T13:59:59.000000Z",
"to": "2025-10-09 21:29:44"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:29:44',
                'updated_at' => '2025-10-09 21:29:44',
            ),
            369 => 
            array (
                'id' => 370,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '6',
                'changes' => '{
"title": {
"from": null,
"to": "PKD Komisariat"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": null
},
"kategori_agenda_id": {
"from": null,
"to": "2"
},
"sc_id": {
"from": null,
"to": "33"
},
"oc_id": {
"from": null,
"to": "38"
},
"dateTime": {
"from": null,
"to": "2025-10-30T21:31"
},
"tempat": {
"from": null,
"to": "PCNU"
},
"tingkat": {
"from": null,
"to": "komisariat"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "082709fc-959f-4351-bf07-45517d5f2780"
},
"updated_at": {
"from": null,
"to": "2025-10-09 21:31:19"
},
"created_at": {
"from": null,
"to": "2025-10-09 21:31:19"
},
"id": {
"from": null,
"to": 6
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:31:19',
                'updated_at' => '2025-10-09 21:31:19',
            ),
            370 => 
            array (
                'id' => 371,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '6',
                'changes' => '{
"status_terlaksana": {
"from": "Belum Terlaksana",
"to": "Terlaksana"
},
"jumlah_peserta": {
"from": null,
"to": "5"
},
"evaluasi": {
"from": null,
"to": "tttttttttttttt"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-09T14:31:19.000000Z",
"to": "2025-10-09 21:32:00"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:32:00',
                'updated_at' => '2025-10-09 21:32:00',
            ),
            371 => 
            array (
                'id' => 372,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '7',
                'changes' => '{
"title": {
"from": null,
"to": "Sekolah Jurnalistik"
},
"komisariat_id": {
"from": null,
"to": null
},
"rayon_id": {
"from": null,
"to": null
},
"kategori_agenda_id": {
"from": null,
"to": "4"
},
"sc_id": {
"from": null,
"to": "34"
},
"oc_id": {
"from": null,
"to": "18"
},
"dateTime": {
"from": null,
"to": "2025-10-31T21:36"
},
"tempat": {
"from": null,
"to": "PCNU"
},
"tingkat": {
"from": null,
"to": "cabang"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "9bf767f9-6b37-498a-b74b-b094eba92780"
},
"updated_at": {
"from": null,
"to": "2025-10-09 21:36:10"
},
"created_at": {
"from": null,
"to": "2025-10-09 21:36:10"
},
"id": {
"from": null,
"to": 7
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:36:10',
                'updated_at' => '2025-10-09 21:36:10',
            ),
            372 => 
            array (
                'id' => 373,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '8',
                'changes' => '{
"title": {
"from": null,
"to": "kegiatan lampau"
},
"komisariat_id": {
"from": null,
"to": "3"
},
"rayon_id": {
"from": null,
"to": null
},
"kategori_agenda_id": {
"from": null,
"to": "4"
},
"sc_id": {
"from": null,
"to": "41"
},
"oc_id": {
"from": null,
"to": "28"
},
"dateTime": {
"from": null,
"to": "2023-02-06T14:38"
},
"tempat": {
"from": null,
"to": "PCNU"
},
"tingkat": {
"from": null,
"to": "komisariat"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "c6fd8f8f-5833-43fe-9fd2-31959ca1872e"
},
"updated_at": {
"from": null,
"to": "2025-10-09 21:38:37"
},
"created_at": {
"from": null,
"to": "2025-10-09 21:38:37"
},
"id": {
"from": null,
"to": 8
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:38:37',
                'updated_at' => '2025-10-09 21:38:37',
            ),
            373 => 
            array (
                'id' => 374,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '5',
                'changes' => '{
"id": 5,
"uuid": "4d819605-6f9b-4f00-b140-25a79e0711a4",
"title": "Pelantikan Rayon Teknik",
"cabang": "PMII Cabang Kota Bandung",
"komisariat_id": null,
"rayon_id": 1,
"kategori_agenda_id": 2,
"sc_id": 13,
"oc_id": 14,
"dateTime": "2025-10-10T20:50",
"tempat": "PCNU",
"tingkat": "rayon",
"status_terlaksana": "Terlaksana",
"jumlah_peserta": "10",
"peserta": null,
"evaluasi": "wwwwwwwwwwwwwwwwww",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-10-09T14:41:02.000000Z",
"created_at": "2025-10-09T13:50:22.000000Z",
"updated_at": "2025-10-09T14:41:02.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/5/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:41:02',
                'updated_at' => '2025-10-09 21:41:02',
            ),
            374 => 
            array (
                'id' => 375,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '6',
                'changes' => '{
"id": 6,
"uuid": "082709fc-959f-4351-bf07-45517d5f2780",
"title": "PKD Komisariat",
"cabang": "PMII Cabang Kota Bandung",
"komisariat_id": 1,
"rayon_id": null,
"kategori_agenda_id": 2,
"sc_id": 33,
"oc_id": 38,
"dateTime": "2025-10-30T21:31",
"tempat": "PCNU",
"tingkat": "komisariat",
"status_terlaksana": "Terlaksana",
"jumlah_peserta": "5",
"peserta": null,
"evaluasi": "tttttttttttttt",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-10-09T14:41:05.000000Z",
"created_at": "2025-10-09T14:31:19.000000Z",
"updated_at": "2025-10-09T14:41:05.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/6/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:41:05',
                'updated_at' => '2025-10-09 21:41:05',
            ),
            375 => 
            array (
                'id' => 376,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '7',
                'changes' => '{
"id": 7,
"uuid": "9bf767f9-6b37-498a-b74b-b094eba92780",
"title": "Sekolah Jurnalistik",
"cabang": "PMII Cabang Kota Bandung",
"komisariat_id": null,
"rayon_id": null,
"kategori_agenda_id": 4,
"sc_id": 34,
"oc_id": 18,
"dateTime": "2025-10-31T21:36",
"tempat": "PCNU",
"tingkat": "cabang",
"status_terlaksana": "Belum Terlaksana",
"jumlah_peserta": null,
"peserta": null,
"evaluasi": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-09T14:41:09.000000Z",
"created_at": "2025-10-09T14:36:10.000000Z",
"updated_at": "2025-10-09T14:41:09.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/7/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:41:09',
                'updated_at' => '2025-10-09 21:41:09',
            ),
            376 => 
            array (
                'id' => 377,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => '{
"title": {
"from": null,
"to": "PKD Komi"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": null
},
"kategori_agenda_id": {
"from": null,
"to": "3"
},
"sc_id": {
"from": null,
"to": "35"
},
"oc_id": {
"from": null,
"to": "34"
},
"dateTime": {
"from": null,
"to": "2025-10-09T20:41"
},
"tempat": {
"from": null,
"to": "PCNU"
},
"tingkat": {
"from": null,
"to": "komisariat"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "c14731b8-99a9-437c-ac38-1739e7a9805c"
},
"updated_at": {
"from": null,
"to": "2025-10-09 21:41:41"
},
"created_at": {
"from": null,
"to": "2025-10-09 21:41:41"
},
"id": {
"from": null,
"to": 9
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:41:41',
                'updated_at' => '2025-10-09 21:41:41',
            ),
            377 => 
            array (
                'id' => 378,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '10',
                'changes' => '{
"title": {
"from": null,
"to": "PKD Desember"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"rayon_id": {
"from": null,
"to": null
},
"kategori_agenda_id": {
"from": null,
"to": "2"
},
"sc_id": {
"from": null,
"to": "34"
},
"oc_id": {
"from": null,
"to": "22"
},
"dateTime": {
"from": null,
"to": "2025-12-01T21:41"
},
"tempat": {
"from": null,
"to": "PCNU"
},
"tingkat": {
"from": null,
"to": "komisariat"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "bfb35aa1-ad4b-4f0c-ac2b-3fae9b276049"
},
"updated_at": {
"from": null,
"to": "2025-10-09 21:42:09"
},
"created_at": {
"from": null,
"to": "2025-10-09 21:42:09"
},
"id": {
"from": null,
"to": 10
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:42:09',
                'updated_at' => '2025-10-09 21:42:09',
            ),
            378 => 
            array (
                'id' => 379,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => '{
"status_terlaksana": {
"from": "Belum Terlaksana",
"to": "Terlaksana"
},
"jumlah_peserta": {
"from": null,
"to": "90"
},
"evaluasi": {
"from": null,
"to": "wwwwwwwwwww"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-09T14:41:41.000000Z",
"to": "2025-10-09 21:42:58"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:42:58',
                'updated_at' => '2025-10-09 21:42:58',
            ),
            379 => 
            array (
                'id' => 380,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => '{
"evaluasi": {
"from": "wwwwwwwwwww",
"to": "90"
},
"updated_at": {
"from": "2025-10-09T14:42:58.000000Z",
"to": "2025-10-09 21:43:32"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:43:32',
                'updated_at' => '2025-10-09 21:43:32',
            ),
            380 => 
            array (
                'id' => 381,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 21:45:15',
                'updated_at' => '2025-10-09 21:45:15',
            ),
            381 => 
            array (
                'id' => 382,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 22:04:01',
                'updated_at' => '2025-10-09 22:04:01',
            ),
            382 => 
            array (
                'id' => 383,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 22:04:41',
                'updated_at' => '2025-10-09 22:04:41',
            ),
            383 => 
            array (
                'id' => 384,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 22:08:00',
                'updated_at' => '2025-10-09 22:08:00',
            ),
            384 => 
            array (
                'id' => 385,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 22:16:19',
                'updated_at' => '2025-10-09 22:16:19',
            ),
            385 => 
            array (
                'id' => 386,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => '{
"peserta": {
"from": null,
"to": "[\\"42\\",\\"13\\"]"
},
"updated_at": {
"from": "2025-10-09T14:43:32.000000Z",
"to": "2025-10-09 23:34:49"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-09 23:34:49',
                'updated_at' => '2025-10-09 23:34:49',
            ),
            386 => 
            array (
                'id' => 387,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:19:32',
                'updated_at' => '2025-10-10 16:19:32',
            ),
            387 => 
            array (
                'id' => 388,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '62',
                'changes' => '{
"title": {
"from": null,
"to": "E-Book"
},
"url": {
"from": null,
"to": "\\/publikasi\\/ebook"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:21:04"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:21:04"
},
"id": {
"from": null,
"to": 62
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:21:04',
                'updated_at' => '2025-10-10 16:21:04',
            ),
            388 => 
            array (
                'id' => 389,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '63',
                'changes' => '{
"title": {
"from": null,
"to": "Kategori Artikel"
},
"url": {
"from": null,
"to": "\\/publikasi\\/kategori_artikel"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:21:36"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:21:36"
},
"id": {
"from": null,
"to": 63
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:21:36',
                'updated_at' => '2025-10-10 16:21:36',
            ),
            389 => 
            array (
                'id' => 390,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '64',
                'changes' => '{
"title": {
"from": null,
"to": "Kategori E-Book"
},
"url": {
"from": null,
"to": "\\/publikasi\\/kategori_ebook"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:22:09"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:22:09"
},
"id": {
"from": null,
"to": 64
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:22:09',
                'updated_at' => '2025-10-10 16:22:09',
            ),
            390 => 
            array (
                'id' => 391,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:22:27',
                'updated_at' => '2025-10-10 16:22:27',
            ),
            391 => 
            array (
                'id' => 392,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '65',
                'changes' => '{
"title": {
"from": null,
"to": "Review Artikel"
},
"url": {
"from": null,
"to": "\\/publikasi\\/review"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:40:16"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:40:16"
},
"id": {
"from": null,
"to": 65
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:40:16',
                'updated_at' => '2025-10-10 16:40:16',
            ),
            392 => 
            array (
                'id' => 393,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:40:31',
                'updated_at' => '2025-10-10 16:40:31',
            ),
            393 => 
            array (
                'id' => 394,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriEbook',
                'model_type' => 'Modules\\Publikasi\\Models\\KategoriEbook',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": null,
"to": "Keagamaan"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "c784a146-f044-4059-8cf0-8b088c1b53d1"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:57:24"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:57:24"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/publikasi/kategori_ebook/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:24',
                'updated_at' => '2025-10-10 16:57:24',
            ),
            394 => 
            array (
                'id' => 395,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriEbook',
                'model_type' => 'Modules\\Publikasi\\Models\\KategoriEbook',
                'model_id' => '2',
                'changes' => '{
"name": {
"from": null,
"to": "Teknik"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "b33612a4-ff3b-40e6-bf78-bc68b3e90548"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:57:36"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:57:36"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/publikasi/kategori_ebook/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:36',
                'updated_at' => '2025-10-10 16:57:36',
            ),
            395 => 
            array (
                'id' => 396,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriArtikel',
                'model_type' => 'Modules\\Publikasi\\Models\\KategoriArtikel',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": null,
"to": "Keislaman"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "99c1a0b0-4a15-4a48-8197-968adc7235e9"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:57:45"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:57:45"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/publikasi/kategori_artikel/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:45',
                'updated_at' => '2025-10-10 16:57:45',
            ),
            396 => 
            array (
                'id' => 397,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriArtikel',
                'model_type' => 'Modules\\Publikasi\\Models\\KategoriArtikel',
                'model_id' => '2',
                'changes' => '{
"name": {
"from": null,
"to": "Gerakan Mahasiswa"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "53e1d615-e0d4-40a9-8a48-0225a81f87ab"
},
"updated_at": {
"from": null,
"to": "2025-10-10 16:57:53"
},
"created_at": {
"from": null,
"to": "2025-10-10 16:57:53"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/publikasi/kategori_artikel/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:53',
                'updated_at' => '2025-10-10 16:57:53',
            ),
            397 => 
            array (
                'id' => 398,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-29 20:42:41',
                'updated_at' => '2025-10-29 20:42:41',
            ),
            398 => 
            array (
                'id' => 399,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '9',
                'changes' => '{
"peserta": {
"from": "[\\"42\\",\\"13\\"]",
"to": "[\\"44\\",\\"41\\",\\"42\\",\\"13\\"]"
},
"updated_at": {
"from": "2025-10-09T16:34:49.000000Z",
"to": "2025-10-29 20:45:01"
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-29 20:45:01',
                'updated_at' => '2025-10-29 20:45:01',
            ),
            399 => 
            array (
                'id' => 400,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '11',
                'changes' => '{
"id": 11,
"uuid": "34ee9a35-2ed1-45f5-b9ae-753a09b42d60",
"fullname": "Kiara Tolol",
"komisariat_id": 1,
"rayon_id": 1,
"user_id": 10,
"level_kaderisasi_id": 5,
"nim_nik": "624321111111",
"jk": "P",
"tempat_lahir": "Ea ratione fugit qu",
"tgl_lahir": "1998-03-15",
"alamat": "Praesentium exercita",
"alamat_domisili": null,
"sma": "Voluptatem maxime su",
"thn_lulus_sma": "5521",
"thn_masuk": "2024",
"prodi": null,
"no_telp": null,
"thn_mapaba": "2021",
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-29T14:01:44.000000Z",
"created_at": "2025-10-07T03:02:06.000000Z",
"updated_at": "2025-10-29T14:01:44.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/11/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-29 21:01:44',
                'updated_at' => '2025-10-29 21:01:44',
            ),
            400 => 
            array (
                'id' => 401,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '10',
                'changes' => '{
"id": 10,
"uuid": "05d4278c-8375-4b82-a71f-2acfd98992d0",
"fullname": "Kiara Tolol",
"komisariat_id": 1,
"rayon_id": 1,
"user_id": 10,
"level_kaderisasi_id": 5,
"nim_nik": "624321111111",
"jk": "P",
"tempat_lahir": "Ea ratione fugit qu",
"tgl_lahir": "1998-03-15",
"alamat": "Praesentium exercita",
"alamat_domisili": null,
"sma": "Voluptatem maxime su",
"thn_lulus_sma": "5521",
"thn_masuk": "2024",
"prodi": null,
"no_telp": null,
"thn_mapaba": "2021",
"thn_pkd": null,
"thn_pkl": null,
"thn_pkn": null,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-29T14:01:49.000000Z",
"created_at": "2025-10-07T03:02:06.000000Z",
"updated_at": "2025-10-29T14:01:49.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/10/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-29 21:01:49',
                'updated_at' => '2025-10-29 21:01:49',
            ),
            401 => 
            array (
                'id' => 402,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '66',
                'changes' => '{
"title": {
"from": null,
"to": "Template CRUD"
},
"url": {
"from": null,
"to": "\\/master\\/template_crud"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-29 21:09:10"
},
"created_at": {
"from": null,
"to": "2025-10-29 21:09:10"
},
"id": {
"from": null,
"to": 66
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-29 21:09:10',
                'updated_at' => '2025-10-29 21:09:10',
            ),
            402 => 
            array (
                'id' => 403,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-29 21:09:28',
                'updated_at' => '2025-10-29 21:09:28',
            ),
        ));
        
        
    }
}