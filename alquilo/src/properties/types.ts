export interface CreateProperty {
    name: string;
    description?: string;
}

export type UpdateProperty = Partial<CreateProperty>;

export interface Property extends CreateProperty {
    propertyId: number;
}

