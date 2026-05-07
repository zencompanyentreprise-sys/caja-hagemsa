import { prisma } from "../prisma.js";
import type { CreateProperty, Property, UpdateProperty } from "./types.js";

export interface PropertiesService {
    getAllProperties(): Promise<any[]>;
    createProperty(data: CreateProperty): Promise<Property>;
    updateProperty(id: number, data: UpdateProperty): Promise<Property>;
}

export const propertiesService: PropertiesService = {
    getAllProperties: async () => {
        const properties = await prisma.property.findMany();
        return properties;
    },
    createProperty: async (data: CreateProperty) => {
        const property = await prisma.property.create({
            data: {
                name: data.name,
                description: data.description || "",
            },
        });
        return property;
    },
    updateProperty: async (id: number, data: UpdateProperty) => {
        const property = await prisma.property.update({
            where: { propertyId: id },
            data: {
                ...data,
            },
        });
        return property;
    }
} 