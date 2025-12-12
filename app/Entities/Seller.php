<?php

namespace App\Entities;

use App\Enums\SellerStatus;

class Seller
{
    public string $id;
    public string $storeName;
    public ?string $storeDescription;
    public string $picName;
    public string $picPhone;
    public string $picEmail;
    public ?string $picStreet;
    public ?string $picRT;
    public ?string $picRW;
    public ?string $picVillage;
    public ?string $picCity;
    public ?string $picProvince;
    public ?string $picKtpNumber;
    public ?string $picPhotoPath;
    public ?string $picKtpFilePath;
    public SellerStatus $status;
    public ?\DateTime $createdAt;
    public ?\DateTime $updatedAt;

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                if ($key === 'status' && is_string($value)) {
                    $this->status = SellerStatus::tryFrom($value) ?? SellerStatus::PENDING;
                } elseif (($key === 'createdAt' || $key === 'updatedAt') && is_string($value)) {
                    $this->{$key} = new \DateTime($value);
                } else {
                    $this->{$key} = $value;
                }
            }
        }
    }

    public function validate(): bool
    {
        return !empty($this->storeName) && !empty($this->picName) && !empty($this->picPhone) && !empty($this->picEmail);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id ?? null,
            'storeName' => $this->storeName ?? null,
            'storeDescription' => $this->storeDescription ?? null,
            'picName' => $this->picName ?? null,
            'picPhone' => $this->picPhone ?? null,
            'picEmail' => $this->picEmail ?? null,
            'picStreet' => $this->picStreet ?? null,
            'picRT' => $this->picRT ?? null,
            'picRW' => $this->picRW ?? null,
            'picVillage' => $this->picVillage ?? null,
            'picCity' => $this->picCity ?? null,
            'picProvince' => $this->picProvince ?? null,
            'picKtpNumber' => $this->picKtpNumber ?? null,
            'picPhotoPath' => $this->picPhotoPath ?? null,
            'picKtpFilePath' => $this->picKtpFilePath ?? null,
            'status' => $this->status->value ?? SellerStatus::PENDING->value,
            'createdAt' => $this->createdAt ? $this->createdAt->format('Y-m-d H:i:s') : null,
            'updatedAt' => $this->updatedAt ? $this->updatedAt->format('Y-m-d H:i:s') : null,
        ];
    }
}
