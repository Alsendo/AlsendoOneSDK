<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Type;

use InvalidArgumentException;

/**
 * Available shipping services accessible through the Alsendo (Apaczka) API v2.
 *
 * Each constant is a human-readable identifier whose value is the service ID.
 * Use {@see Service::from()} / {@see Service::tryFrom()} to obtain a Service
 * instance carrying the id in its $value property, with code(), label() and
 * supplier() accessors. Instances are cached, so two instances of the same
 * service id are identical (===).
 */
class Service
{
    public const UpsStandard = 1;
    public const UpsExpressSaver = 2;
    public const UpsExpressBy12 = 3;
    public const UpsExpressPlusBy9 = 4;
    public const UpsStandardInternational = 5;
    public const UpsExpressSaverInternational = 6;
    public const UpsExpedited = 8;
    public const UpsAccessPointToHome = 13;
    public const UpsAccessPointToAccessPoint = 14;
    public const UpsHomeToAccessPoint = 15;
    public const UpsHomeToAccessPointInternational = 16;
    public const DpdCourier = 21;
    public const DpdCourierEurope = 22;
    public const DpdPickupHomeToPoint = 23;
    public const DpdCourierBy930 = 24;
    public const DpdCourierBy12 = 25;
    public const DpdPickupPointToPoint = 26;
    public const DpdMaxInternational = 27;
    public const DpdAllegroSmart = 28;
    public const DpdPickupEurope = 29;
    public const DpdPickupPointToHome = 30;
    public const DpdPickupHomeToMachine = 32;
    public const DpdPickupPointToMachine = 33;
    public const InPostPaczkomatAllegroSmart = 40;
    public const InPostPaczkomat = 41;
    public const InPostCourier = 42;
    public const InPostPaczkomatToHome = 43;
    public const InPostInternationalHomeToPoint = 45;
    public const InPostInternationalPaczkomat = 46;
    public const InPostFastReturnsPaczkomatToHome = 47;
    public const OrlenPaczkaPointToPoint = 50;
    public const OrlenPaczkaHomeToPoint = 53;
    public const PocztexCourierHomeToHome = 60;
    public const PocztexCourierBy9 = 61;
    public const PocztexCourierBy12 = 62;
    public const PocztexCourierBy17 = 63;
    public const PocztexCourierHomeToPoint = 64;
    public const PocztexPointToHome = 65;
    public const PocztexPointToPoint = 66;
    public const PocztexAllegroSmart = 67;
    public const PocztexAllegroSmartPointToPoint = 68;
    public const PocztexCargo = 69;
    public const PocztaPolskaUkraine = 71;
    public const DhlParcelCourier = 82;
    public const DhlParcelCourierBy12 = 83;
    public const DhlParcelCourierBy9 = 84;
    public const DhlPopHomeToPoint = 86;
    public const DhlPopPointToHome = 87;
    public const DhlAlsendoInternationalWarehouseToHome = 90;
    public const DhlParcelConnectHomeToHome = 91;
    public const DhlParcelConnectHomeToPoint = 92;
    public const RabenInternational = 140;
    public const GeisCargo = 150;
    public const FedExCourier = 151;
    public const FedExInternationalEconomy = 153;
    public const AlsendoDpdGermany = 191;
    public const GlsInternational = 200;
    public const GlsCourier = 201;
    public const GlsDomesticHomeToHome = 202;
    public const GlsDomesticHomeToPoint = 203;
    public const GlsDomesticPointToHome = 204;
    public const GlsInternationalHomeToHome = 205;
    public const GlsInternationalHomeToPoint = 206;
    public const GlsInternationalPointToHome = 207;
    public const GlsInternationalImportPointToHome = 208;
    public const GlsRomaniaCourier = 209;
    public const GlsRomaniaHomeToMachine = 212;
    public const GlsRomaniaInternational = 213;
    public const GlsRomaniaMachineToMachine = 214;
    public const GlsRomaniaMachineToHome = 215;
    public const PostaRomanaStandard = 216;
    public const SamedayRomaniaNextDay = 217;
    public const SamedayRomaniaHomeToMachine = 218;
    public const SamedayRomaniaMachineToMachine = 219;
    public const CargusRomaniaStandard = 221;
    public const CargusRomaniaEasyCollect = 222;
    public const CargusRomaniaEasyCollectLockerS = 223;
    public const CargusRomaniaEasyCollectLockerM = 224;
    public const CargusRomaniaEasyCollectLockerL = 225;
    public const CargusRomaniaEasyCollectLockerXl = 226;
    public const CargusRomaniaStandard30 = 227;
    public const CargusRomaniaStandard50 = 228;
    public const PallexRomania = 229;
    public const HellmannDomestic = 230;
    public const HellmannInternational = 231;
    public const FanCourierRomaniaStandard = 232;
    public const FanCourierRomaniaHomeToMachine = 233;
    public const FanCourierRomaniaMachineToMachine = 234;
    public const FanCourierRomaniaMachineToHome = 235;
    public const FanCourierRomaniaFanMarfa = 236;
    public const BooKurierBucharest24 = 237;
    public const BooKurierMetropolitan = 238;
    public const DragonStarStandard = 239;
    public const RhenusLogistics = 240;
    public const GeodisDomestic = 250;
    public const GeodisInternational = 251;
    public const AmbroExpress = 260;
    public const AmbroExpressInternational = 261;
    public const AlsendoInternationalCblWarehouseToHome = 310;
    public const AlsendoInternationalCblWarehouseToPoint = 311;
    public const AlsendoInternationalPpCblPointToHome = 312;
    public const AlsendoInternationalPpCblPointToPoint = 315;
    public const PacketaLinehaulPointToHome = 313;
    public const PacketaLinehaulPointToPoint = 314;
    public const PacketaWarehouseToHome = 316;
    public const PacketaWarehouseToPoint = 317;

    /** @var int */
    public $value;

    /** @var array<int, self> */
    private static $instances = [];

    private function __construct(int $value)
    {
        $this->value = $value;
    }

    /**
     * Create a Service instance from the integer service ID.
     *
     * @throws InvalidArgumentException when the service ID is unknown
     */
    public static function from(int $value): self
    {
        $service = self::tryFrom($value);
        if ($service === null) {
            throw new InvalidArgumentException(sprintf('Unknown service ID: %d', $value));
        }

        return $service;
    }

    /**
     * Try to create a Service instance, returning null for unknown IDs.
     */
    public static function tryFrom(int $value): ?self
    {
        if (!isset(self::codeMap()[$value])) {
            return null;
        }

        if (!isset(self::$instances[$value])) {
            self::$instances[$value] = new self($value);
        }

        return self::$instances[$value];
    }

    /**
     * All known services.
     *
     * @return self[]
     */
    public static function cases(): array
    {
        return array_map(static function (int $value): self {
            return self::from($value);
        }, array_keys(self::codeMap()));
    }

    /**
     * Get the original API service code.
     */
    public function code(): string
    {
        return self::codeMap()[$this->value];
    }

    /**
     * Get the human-readable service name.
     */
    public function label(): string
    {
        return self::labelMap()[$this->value];
    }

    /**
     * Get the supplier name for this service.
     */
    public function supplier(): string
    {
        return self::supplierMap()[$this->value];
    }

    /**
     * @return array<int, string>
     */
    private static function codeMap(): array
    {
        return [
            self::UpsStandard => 'UPS_K_STANDARD',
            self::UpsExpressSaver => 'UPS_K_EX_SAV',
            self::UpsExpressBy12 => 'UPS_K_EX',
            self::UpsExpressPlusBy9 => 'UPS_K_EXP_PLUS',
            self::UpsStandardInternational => 'UPS_Z_STANDARD',
            self::UpsExpressSaverInternational => 'UPS_Z_EX_SAV',
            self::UpsExpedited => 'UPS_Z_EXPEDITED',
            self::UpsAccessPointToHome => 'UPS_K_STD_APDR',
            self::UpsAccessPointToAccessPoint => 'UPS_K_STD_APAP',
            self::UpsHomeToAccessPoint => 'UPS_K_STD_DRAP',
            self::UpsHomeToAccessPointInternational => 'UPS_F_STD_DRAP',
            self::DpdCourier => 'DPD_CLASSIC',
            self::DpdCourierEurope => 'DPD_CLASSIC_FOREIGN',
            self::DpdPickupHomeToPoint => 'DPD_PICKUP',
            self::DpdCourierBy930 => 'DPD_CLASSIC_0930',
            self::DpdCourierBy12 => 'DPD_CLASSIC_1200',
            self::DpdPickupPointToPoint => 'DPD_PICKUP_P2P',
            self::DpdMaxInternational => 'DPD_MAX_FOREIGN',
            self::DpdAllegroSmart => 'ALLEGRO_DPD',
            self::DpdPickupEurope => 'DPD_PICKUP_FOREIGN',
            self::DpdPickupPointToHome => 'DPD_PICKUP_P2D',
            self::DpdPickupHomeToMachine => 'DPD_PICKUP_D2A',
            self::DpdPickupPointToMachine => 'DPD_PICKUP_P2A',
            self::InPostPaczkomatAllegroSmart => 'PACZKOMAT_ALLEGRO',
            self::InPostPaczkomat => 'PACZKOMAT',
            self::InPostCourier => 'INPOST',
            self::InPostPaczkomatToHome => 'INPOST_P2D',
            self::InPostInternationalHomeToPoint => 'INPOST_INTERNATIONAL_D2P',
            self::InPostInternationalPaczkomat => 'INPOST_INTERNATIONAL_P2P',
            self::InPostFastReturnsPaczkomatToHome => 'INPOST_FAST_RETURNS_P2D',
            self::OrlenPaczkaPointToPoint => 'PWR',
            self::OrlenPaczkaHomeToPoint => 'ORLEN_D2P',
            self::PocztexCourierHomeToHome => 'POCZTEX',
            self::PocztexCourierBy9 => 'POCZTEX_9',
            self::PocztexCourierBy12 => 'POCZTEX_12',
            self::PocztexCourierBy17 => 'POCZTEX_17',
            self::PocztexCourierHomeToPoint => 'POCZTEX_D2P',
            self::PocztexPointToHome => 'POCZTEX_P2D',
            self::PocztexPointToPoint => 'POCZTEX_P2P',
            self::PocztexAllegroSmart => 'ALLEGRO_POCZTEX',
            self::PocztexAllegroSmartPointToPoint => 'ALLEGRO_POCZTEX_POINT2POINT',
            self::PocztexCargo => 'POCZTEX_CARGO',
            self::PocztaPolskaUkraine => 'POCZTA_UA',
            self::DhlParcelCourier => 'DHLSTD',
            self::DhlParcelCourierBy12 => 'DHL12',
            self::DhlParcelCourierBy9 => 'DHL09',
            self::DhlPopHomeToPoint => 'DHLPARCEL',
            self::DhlPopPointToHome => 'DHL_P2D',
            self::DhlAlsendoInternationalWarehouseToHome => 'DHL_DE',
            self::DhlParcelConnectHomeToHome => 'DHL_INTERNATIONAL_D2D',
            self::DhlParcelConnectHomeToPoint => 'DHL_INTERNATIONAL_D2P',
            self::RabenInternational => 'RABEN_FOREIGN',
            self::GeisCargo => 'KEX_EXPRESS',
            self::FedExCourier => 'FEDEX',
            self::FedExInternationalEconomy => 'FEDEX_FOREIGN_ECONOMY',
            self::AlsendoDpdGermany => 'APACZKA_DPD',
            self::GlsInternational => 'GLS_FOREIGN',
            self::GlsCourier => 'GLS',
            self::GlsDomesticHomeToHome => 'GLS_DOMESTIC_D2D',
            self::GlsDomesticHomeToPoint => 'GLS_DOMESTIC_D2P',
            self::GlsDomesticPointToHome => 'GLS_DOMESTIC_P2D',
            self::GlsInternationalHomeToHome => 'GLS_FOREIGN_D2D',
            self::GlsInternationalHomeToPoint => 'GLS_FOREIGN_D2P',
            self::GlsInternationalPointToHome => 'GLS_FOREIGN_P2D',
            self::GlsInternationalImportPointToHome => 'GLS_FOREIGN_IMPORT_P2D',
            self::GlsRomaniaCourier => 'GLS_RO_D2D',
            self::GlsRomaniaHomeToMachine => 'GLS_RO_D2A',
            self::GlsRomaniaInternational => 'GLS_RO_INTL',
            self::GlsRomaniaMachineToMachine => 'GLS_RO_A2A',
            self::GlsRomaniaMachineToHome => 'GLS_RO_A2D',
            self::PostaRomanaStandard => 'POSTA_RO_D2D',
            self::SamedayRomaniaNextDay => 'SAMEDAY_RO_D2D',
            self::SamedayRomaniaHomeToMachine => 'SAMEDAY_RO_D2A',
            self::SamedayRomaniaMachineToMachine => 'SAMEDAY_RO_A2A',
            self::CargusRomaniaStandard => 'CARGUS_RO_D2D',
            self::CargusRomaniaEasyCollect => 'CARGUS_RO_D2P',
            self::CargusRomaniaEasyCollectLockerS => 'CARGUS_RO_D2A_S',
            self::CargusRomaniaEasyCollectLockerM => 'CARGUS_RO_D2A_M',
            self::CargusRomaniaEasyCollectLockerL => 'CARGUS_RO_D2A_L',
            self::CargusRomaniaEasyCollectLockerXl => 'CARGUS_RO_D2A_XL',
            self::CargusRomaniaStandard30 => 'CARGUS_RO_D2D_30',
            self::CargusRomaniaStandard50 => 'CARGUS_RO_D2D_50',
            self::PallexRomania => 'PALLEX_RO_D2D',
            self::HellmannDomestic => 'HELLMANN',
            self::HellmannInternational => 'HELLMANN_FOREIGN',
            self::FanCourierRomaniaStandard => 'FAN_RO_D2D',
            self::FanCourierRomaniaHomeToMachine => 'FAN_RO_D2A',
            self::FanCourierRomaniaMachineToMachine => 'FAN_RO_A2A',
            self::FanCourierRomaniaMachineToHome => 'FAN_RO_A2D',
            self::FanCourierRomaniaFanMarfa => 'FAN_RO_MARFA',
            self::BooKurierBucharest24 => 'BOOKURIER_BUCURESTI_24',
            self::BooKurierMetropolitan => 'BOOKURIER_METROPOLITAN',
            self::DragonStarStandard => 'DRAGON_STAR_STANDARD',
            self::RhenusLogistics => 'RHENUS',
            self::GeodisDomestic => 'PEKAES',
            self::GeodisInternational => 'PEKAES_FOREIGN',
            self::AmbroExpress => 'AMBRO',
            self::AmbroExpressInternational => 'AMBRO_FOREIGN',
            self::AlsendoInternationalCblWarehouseToHome => 'CBL_P2D',
            self::AlsendoInternationalCblWarehouseToPoint => 'CBL_P2P',
            self::AlsendoInternationalPpCblPointToHome => 'PP_CBL_LINEHAUL_P2D',
            self::AlsendoInternationalPpCblPointToPoint => 'LINEHAUL_PP_CBL_P2P',
            self::PacketaLinehaulPointToHome => 'PP_PACKETA_LINEHAUL_P2D',
            self::PacketaLinehaulPointToPoint => 'PP_PACKETA_LINEHAUL_P2P',
            self::PacketaWarehouseToHome => 'PACKETA_P2D',
            self::PacketaWarehouseToPoint => 'PACKETA_P2P',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function labelMap(): array
    {
        return [
            self::UpsStandard => 'UPS Standard',
            self::UpsExpressSaver => 'UPS Express Saver',
            self::UpsExpressBy12 => 'UPS Express Plus by 12:00',
            self::UpsExpressPlusBy9 => 'UPS Express Plus by 9:00',
            self::UpsStandardInternational => 'UPS Standard (international)',
            self::UpsExpressSaverInternational => 'UPS Express Saver (international)',
            self::UpsExpedited => 'UPS Expedited',
            self::UpsAccessPointToHome => 'UPS AP Point-to-Door',
            self::UpsAccessPointToAccessPoint => 'UPS AP Point-to-Point',
            self::UpsHomeToAccessPoint => 'UPS AP Door-to-Point',
            self::UpsHomeToAccessPointInternational => 'UPS AP Door-to-Point (international)',
            self::DpdCourier => 'DPD Courier',
            self::DpdCourierEurope => 'DPD Courier Europe',
            self::DpdPickupHomeToPoint => 'DPD Pickup Door-to-Point',
            self::DpdCourierBy930 => 'DPD Courier by 9:30',
            self::DpdCourierBy12 => 'DPD Courier by 12:00',
            self::DpdPickupPointToPoint => 'DPD Pickup Point-to-Point',
            self::DpdMaxInternational => 'DPD Max',
            self::DpdAllegroSmart => 'Allegro SMART DPD Courier',
            self::DpdPickupEurope => 'DPD Pickup Europe',
            self::DpdPickupPointToHome => 'DPD Pickup Point-to-Door',
            self::DpdPickupHomeToMachine => 'DPD Pickup Door-to-Locker',
            self::DpdPickupPointToMachine => 'DPD Pickup Point-to-Locker',
            self::InPostPaczkomatAllegroSmart => 'Allegro SMART Paczkomat InPost',
            self::InPostPaczkomat => 'InPost Paczkomat',
            self::InPostCourier => 'InPost Courier',
            self::InPostPaczkomatToHome => 'InPost Paczkomat-to-Door',
            self::InPostInternationalHomeToPoint => 'InPost International Door-to-Point',
            self::InPostInternationalPaczkomat => 'InPost International Paczkomat',
            self::InPostFastReturnsPaczkomatToHome => 'InPost Fast Returns Paczkomat-to-Door',
            self::OrlenPaczkaPointToPoint => 'Orlen Paczka Point-to-Point',
            self::OrlenPaczkaHomeToPoint => 'Orlen Paczka Door-to-Point',
            self::PocztexCourierHomeToHome => 'Pocztex Courier Door-to-Door',
            self::PocztexCourierBy9 => 'Pocztex Courier by 9:00',
            self::PocztexCourierBy12 => 'Pocztex Courier by 12:00',
            self::PocztexCourierBy17 => 'Pocztex Courier by 17:00',
            self::PocztexCourierHomeToPoint => 'Pocztex Courier Door-to-Point',
            self::PocztexPointToHome => 'Pocztex Point Point-to-Door',
            self::PocztexPointToPoint => 'Pocztex Point Point-to-Point',
            self::PocztexAllegroSmart => 'Allegro SMART Pocztex',
            self::PocztexAllegroSmartPointToPoint => 'Allegro SMART Pocztex Points',
            self::PocztexCargo => 'Poczta Polska Pallets',
            self::PocztaPolskaUkraine => 'Poczta Polska Ukraine',
            self::DhlParcelCourier => 'DHL Parcel Courier',
            self::DhlParcelCourierBy12 => 'DHL Parcel Courier by 12:00',
            self::DhlParcelCourierBy9 => 'DHL Parcel Courier by 9:00',
            self::DhlPopHomeToPoint => 'DHL POP Door-to-Point',
            self::DhlPopPointToHome => 'DHL POP Point-to-Door',
            self::DhlAlsendoInternationalWarehouseToHome => 'Alsendo International DHL Warehouse-to-Door',
            self::DhlParcelConnectHomeToHome => 'DHL Parcel Connect Door-to-Door',
            self::DhlParcelConnectHomeToPoint => 'DHL Parcel Connect Door-to-Point',
            self::RabenInternational => 'Raben',
            self::GeisCargo => 'Geis Cargo',
            self::FedExCourier => 'FedEx Courier',
            self::FedExInternationalEconomy => 'FedEx International Economy',
            self::AlsendoDpdGermany => 'Apaczka Germany',
            self::GlsInternational => 'GLS International',
            self::GlsCourier => 'GLS Courier',
            self::GlsDomesticHomeToHome => 'GLS Courier Door-to-Door',
            self::GlsDomesticHomeToPoint => 'GLS Courier Door-to-Point',
            self::GlsDomesticPointToHome => 'GLS Courier Point-to-Door',
            self::GlsInternationalHomeToHome => 'GLS International Door-to-Door',
            self::GlsInternationalHomeToPoint => 'GLS International Door-to-Point',
            self::GlsInternationalPointToHome => 'GLS International Point-to-Door',
            self::GlsInternationalImportPointToHome => 'GLS International Import Point-to-Door',
            self::GlsRomaniaCourier => 'GLS Romania Courier',
            self::GlsRomaniaHomeToMachine => 'GLS Romania Door-to-Locker',
            self::GlsRomaniaInternational => 'GLS Romania International',
            self::GlsRomaniaMachineToMachine => 'GLS Romania Locker-to-Locker',
            self::GlsRomaniaMachineToHome => 'GLS Romania Locker-to-Door',
            self::PostaRomanaStandard => 'Posta Romana Standard',
            self::SamedayRomaniaNextDay => 'Sameday Romania NextDay',
            self::SamedayRomaniaHomeToMachine => 'Sameday Romania Door-to-Locker',
            self::SamedayRomaniaMachineToMachine => 'Sameday Romania Locker-to-Locker',
            self::CargusRomaniaStandard => 'Cargus Romania Standard',
            self::CargusRomaniaEasyCollect => 'Cargus Romania Easy Collect',
            self::CargusRomaniaEasyCollectLockerS => 'Cargus Romania Easy Collect Locker S',
            self::CargusRomaniaEasyCollectLockerM => 'Cargus Romania Easy Collect Locker M',
            self::CargusRomaniaEasyCollectLockerL => 'Cargus Romania Easy Collect Locker L',
            self::CargusRomaniaEasyCollectLockerXl => 'Cargus Romania Easy Collect Locker XL',
            self::CargusRomaniaStandard30 => 'Cargus Romania Standard 30+',
            self::CargusRomaniaStandard50 => 'Cargus Romania Standard 50+',
            self::PallexRomania => 'Pallex Romania',
            self::HellmannDomestic => 'Hellmann',
            self::HellmannInternational => 'Hellmann (international)',
            self::FanCourierRomaniaStandard => 'FAN Courier Romania Standard',
            self::FanCourierRomaniaHomeToMachine => 'FAN Courier Romania Fanbox Door-to-Locker',
            self::FanCourierRomaniaMachineToMachine => 'FAN Courier Romania Fanbox Locker-to-Locker',
            self::FanCourierRomaniaMachineToHome => 'FAN Courier Romania Fanbox Locker-to-Door',
            self::FanCourierRomaniaFanMarfa => 'FAN Courier Romania Fan Marfa',
            self::BooKurierBucharest24 => 'BooKurier Bucuresti 24',
            self::BooKurierMetropolitan => 'BooKurier Metropolitan',
            self::DragonStarStandard => 'Dragon Star Standard',
            self::RhenusLogistics => 'Rhenus Logistics',
            self::GeodisDomestic => 'Geodis',
            self::GeodisInternational => 'Geodis (international)',
            self::AmbroExpress => 'Ambro Express',
            self::AmbroExpressInternational => 'Ambro Express International',
            self::AlsendoInternationalCblWarehouseToHome => 'Alsendo International Warehouse-to-Door',
            self::AlsendoInternationalCblWarehouseToPoint => 'Alsendo International Warehouse-to-Point',
            self::AlsendoInternationalPpCblPointToHome => 'Alsendo International Point-to-Door',
            self::AlsendoInternationalPpCblPointToPoint => 'Alsendo International Point-to-Point',
            self::PacketaLinehaulPointToHome => 'Packeta Point-to-Door',
            self::PacketaLinehaulPointToPoint => 'Packeta Point-to-Point',
            self::PacketaWarehouseToHome => 'Packeta Warehouse-to-Door',
            self::PacketaWarehouseToPoint => 'Packeta Warehouse-to-Point',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function supplierMap(): array
    {
        return [
            self::UpsStandard => 'UPS',
            self::UpsExpressSaver => 'UPS',
            self::UpsExpressBy12 => 'UPS',
            self::UpsExpressPlusBy9 => 'UPS',
            self::UpsStandardInternational => 'UPS',
            self::UpsExpressSaverInternational => 'UPS',
            self::UpsExpedited => 'UPS',
            self::UpsAccessPointToHome => 'UPS',
            self::UpsAccessPointToAccessPoint => 'UPS',
            self::UpsHomeToAccessPoint => 'UPS',
            self::UpsHomeToAccessPointInternational => 'UPS',
            self::DpdCourier => 'DPD',
            self::DpdCourierEurope => 'DPD',
            self::DpdPickupHomeToPoint => 'DPD',
            self::DpdCourierBy930 => 'DPD',
            self::DpdCourierBy12 => 'DPD',
            self::DpdPickupPointToPoint => 'DPD',
            self::DpdMaxInternational => 'DPD',
            self::DpdAllegroSmart => 'DPD',
            self::DpdPickupEurope => 'DPD',
            self::DpdPickupPointToHome => 'DPD',
            self::DpdPickupHomeToMachine => 'DPD',
            self::DpdPickupPointToMachine => 'DPD',
            self::InPostPaczkomatAllegroSmart => 'INPOST',
            self::InPostPaczkomat => 'INPOST',
            self::InPostCourier => 'INPOST',
            self::InPostPaczkomatToHome => 'INPOST',
            self::InPostInternationalHomeToPoint => 'INPOST',
            self::InPostInternationalPaczkomat => 'INPOST',
            self::InPostFastReturnsPaczkomatToHome => 'INPOST',
            self::OrlenPaczkaPointToPoint => 'ORLEN',
            self::OrlenPaczkaHomeToPoint => 'ORLEN',
            self::PocztexCourierHomeToHome => 'POCZTA',
            self::PocztexCourierBy9 => 'POCZTA',
            self::PocztexCourierBy12 => 'POCZTA',
            self::PocztexCourierBy17 => 'POCZTA',
            self::PocztexCourierHomeToPoint => 'POCZTA',
            self::PocztexPointToHome => 'POCZTA',
            self::PocztexPointToPoint => 'POCZTA',
            self::PocztexAllegroSmart => 'POCZTA',
            self::PocztexAllegroSmartPointToPoint => 'POCZTA',
            self::PocztexCargo => 'POCZTA',
            self::PocztaPolskaUkraine => 'POCZTA',
            self::DhlParcelCourier => 'DHL',
            self::DhlParcelCourierBy12 => 'DHL',
            self::DhlParcelCourierBy9 => 'DHL',
            self::DhlPopHomeToPoint => 'DHL_PARCEL',
            self::DhlPopPointToHome => 'DHL',
            self::DhlAlsendoInternationalWarehouseToHome => 'DHL_DE',
            self::DhlParcelConnectHomeToHome => 'DHL_INT',
            self::DhlParcelConnectHomeToPoint => 'DHL_INT',
            self::RabenInternational => 'RABEN',
            self::GeisCargo => 'KEX',
            self::FedExCourier => 'FEDEX',
            self::FedExInternationalEconomy => 'FEDEX',
            self::AlsendoDpdGermany => 'DPD',
            self::GlsInternational => 'GLS',
            self::GlsCourier => 'GLS',
            self::GlsDomesticHomeToHome => 'GLS',
            self::GlsDomesticHomeToPoint => 'GLS',
            self::GlsDomesticPointToHome => 'GLS',
            self::GlsInternationalHomeToHome => 'GLS',
            self::GlsInternationalHomeToPoint => 'GLS',
            self::GlsInternationalPointToHome => 'GLS',
            self::GlsInternationalImportPointToHome => 'GLS',
            self::GlsRomaniaCourier => 'GLS',
            self::GlsRomaniaHomeToMachine => 'GLS',
            self::GlsRomaniaInternational => 'GLS',
            self::GlsRomaniaMachineToMachine => 'GLS',
            self::GlsRomaniaMachineToHome => 'GLS',
            self::PostaRomanaStandard => 'POSTA_RO',
            self::SamedayRomaniaNextDay => 'SAMEDAY',
            self::SamedayRomaniaHomeToMachine => 'SAMEDAY',
            self::SamedayRomaniaMachineToMachine => 'SAMEDAY',
            self::CargusRomaniaStandard => 'CARGUS',
            self::CargusRomaniaEasyCollect => 'CARGUS',
            self::CargusRomaniaEasyCollectLockerS => 'CARGUS',
            self::CargusRomaniaEasyCollectLockerM => 'CARGUS',
            self::CargusRomaniaEasyCollectLockerL => 'CARGUS',
            self::CargusRomaniaEasyCollectLockerXl => 'CARGUS',
            self::CargusRomaniaStandard30 => 'CARGUS',
            self::CargusRomaniaStandard50 => 'CARGUS',
            self::PallexRomania => 'PALLEX_RO',
            self::HellmannDomestic => 'HELLMANN',
            self::HellmannInternational => 'HELLMANN',
            self::FanCourierRomaniaStandard => 'FAN_RO',
            self::FanCourierRomaniaHomeToMachine => 'FAN_RO',
            self::FanCourierRomaniaMachineToMachine => 'FAN_RO',
            self::FanCourierRomaniaMachineToHome => 'FAN_RO',
            self::FanCourierRomaniaFanMarfa => 'FAN_RO',
            self::BooKurierBucharest24 => 'BOOKURIER',
            self::BooKurierMetropolitan => 'BOOKURIER',
            self::DragonStarStandard => 'DRAGON_STAR',
            self::RhenusLogistics => 'RHENUS',
            self::GeodisDomestic => 'PEKAES',
            self::GeodisInternational => 'PEKAES',
            self::AmbroExpress => 'AMBRO',
            self::AmbroExpressInternational => 'AMBRO',
            self::AlsendoInternationalCblWarehouseToHome => 'CBL',
            self::AlsendoInternationalCblWarehouseToPoint => 'CBL',
            self::AlsendoInternationalPpCblPointToHome => 'PP_CBL',
            self::AlsendoInternationalPpCblPointToPoint => 'PP_CBL',
            self::PacketaLinehaulPointToHome => 'PP_PACKETA',
            self::PacketaLinehaulPointToPoint => 'PP_PACKETA',
            self::PacketaWarehouseToHome => 'PACKETA',
            self::PacketaWarehouseToPoint => 'PACKETA',
        ];
    }
}
