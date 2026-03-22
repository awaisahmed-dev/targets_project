<?php

namespace backend\models;

use yii\db\ActiveRecord;

class Target extends ActiveRecord
{
    public static function tableName()
    {
        return 'target';
    }

    public function rules()
    {
        return [
            [['title', 'year', 'organization_id', 'account_id', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'required'],
            [['year', 'organization_id', 'account_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'year' => 'Year',
            'organization_id' => 'Organization',
            'account_id' => 'Account',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}