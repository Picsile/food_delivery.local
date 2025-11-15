<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "complaint_image".
 *
 * @property int $complaint_id
 * @property string $photo
 *
 * @property Complaint $complaint
 */
class ComplaintImage extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'complaint_image';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['photo'], 'required'],
            [['photo'], 'string', 'max' => 255],
            [['complaint_id'], 'exist', 'skipOnError' => true, 'targetClass' => Complaint::class, 'targetAttribute' => ['complaint_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'complaint_id' => 'Complaint ID',
            'photo' => 'Photo',
        ];
    }

    /**
     * Gets query for [[Complaint]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComplaint()
    {
        return $this->hasOne(Complaint::class, ['id' => 'complaint_id']);
    }

}
