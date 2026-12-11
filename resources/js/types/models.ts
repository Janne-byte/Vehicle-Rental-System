// Shapes of the Eloquent models as Inertia sends them.
// Money fields are decimal strings (e.g. "60000.00"): never convert them to floats for maths.

export type Option = { value: string; label: string };

export type IdName = { id: number; name: string };

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    per_page: number;
    links: { url: string | null; label: string; active: boolean }[];
};

export type Branch = {
    id: number;
    name: string;
    address: string;
    city: string;
    phone: string;
    latitude: string | null;
    longitude: string | null;
    vehicles_count?: number;
    staff_count?: number;
};

export type VehicleType = {
    id: number;
    name: string;
    required_licence_class: string | null;
    description: string | null;
    vehicles_count?: number;
};

export type VehicleStatus =
    | 'available'
    | 'reserved'
    | 'rented'
    | 'maintenance'
    | 'retired';

export type VehicleImage = {
    id: number;
    vehicle_id: number;
    path: string;
    url: string;
    is_primary: boolean;
};

export type RatePeriod = 'hourly' | 'daily' | 'weekly';

export type RentalRate = {
    id: number;
    vehicle_id: number;
    rate_period: RatePeriod;
    amount: string;
    deposit_amount: string;
    late_fee_per_hour: string;
    is_active: boolean;
};

export type Vehicle = {
    id: number;
    vehicle_type_id: number;
    branch_id: number;
    registration_number: string;
    make: string;
    model: string;
    year: number;
    colour: string;
    seats: number;
    fuel_type: 'petrol' | 'diesel' | 'electric';
    transmission: 'manual' | 'automatic' | null;
    mileage: number;
    status: VehicleStatus;
    vehicle_type?: IdName & { required_licence_class?: string | null };
    branch?: IdName & { city?: string };
    primary_image?: VehicleImage | null;
    images?: VehicleImage[];
    rental_rates?: RentalRate[];
};

export type VerificationStatus = 'pending' | 'verified' | 'rejected';

export type Customer = {
    id: number;
    user_id: number;
    national_id_number: string;
    date_of_birth: string;
    address: string;
    licence_number: string | null;
    licence_class: string | null;
    licence_expiry: string | null;
    verification_status: VerificationStatus;
    verified_at: string | null;
    rejection_reason: string | null;
    created_at: string;
    updated_at: string;
    user?: {
        id: number;
        name: string;
        email: string;
        phone: string;
        created_at?: string;
    };
    verifier?: IdName | null;
};
