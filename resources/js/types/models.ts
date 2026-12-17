export type Event = {
    id: number;
    title: string;
    slug: string;
    description: string;
    venue: string;
    city: string;
    starts_at: string;
    ends_at: string | null;
    poster_image: string | null;
    ticket_price: string | null;
    is_free: boolean;
    ticket_url: string | null;
    is_featured: boolean;
};

export type Mix = {
    id: number;
    title: string;
    slug: string;
    type: 'audio' | 'video';
    genre: string;
    year: number;
    description: string | null;
    cover_image: string | null;
    media_url: string | null;
    duration: string | null;
    plays_count: number;
    is_featured: boolean;
    released_at: string;
};

export type GalleryImage = {
    id: number;
    title: string;
    image_path: string;
    category: string;
    credit: string | null;
    is_featured: boolean;
    sort_order: number;
};

export type SiteImageSlot = {
    key: string;
    label: string;
    hint: string;
    path: string;
    default: string;
    is_custom: boolean;
};

export type Product = {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: string;
    image: string | null;
    category: string;
    sizes: string[] | null;
    colors: string[] | null;
    in_stock: boolean;
    is_featured: boolean;
    sort_order: number;
};

export type Service = {
    id: number;
    title: string;
    slug: string;
    description: string;
    icon: string;
    starting_price: string | null;
    features: string[] | null;
    sort_order: number;
};

export type Testimonial = {
    id: number;
    name: string;
    role: string | null;
    quote: string;
    rating: number;
    is_featured: boolean;
};

export type DeliveryZone = {
    id: number;
    name: string;
    fee: string;
    is_nairobi: boolean;
};

export type Order = {
    id: number;
    order_number: string;
    product_id: number;
    product_name: string;
    product_price: string;
    size: string | null;
    color: string | null;
    quantity: number;
    subtotal: string;
    delivery_zone_id: number | null;
    delivery_zone_name: string;
    delivery_address: string;
    delivery_fee: string;
    total: string;
    customer_name: string;
    customer_phone: string;
    customer_email: string | null;
    mpesa_phone: string;
    mpesa_receipt: string | null;
    mpesa_result_desc: string | null;
    status: string;
    paid_at: string | null;
    created_at: string;
};

export type Booking = {
    id: number;
    name: string;
    email: string;
    phone: string;
    event_type: string;
    event_date: string;
    venue: string | null;
    city: string | null;
    guests: number | null;
    budget: string | null;
    message: string | null;
    status: 'pending' | 'confirmed' | 'completed' | 'cancelled';
    created_at: string;
};

export type ContactMessage = {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    subject: string;
    message: string;
    is_read: boolean;
    created_at: string;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
};
