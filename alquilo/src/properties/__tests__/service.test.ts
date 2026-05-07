import { describe, it, expect } from "vitest";
import { propertiesService } from "../service.js";

describe("propertiesService", () => {
  it("getAllProperties returns an array of properties", async () => {
    const props = await propertiesService.getAllProperties();
    expect(Array.isArray(props)).toBe(true);
    expect(props.length).toBeGreaterThan(0);
  });

  it("createProperty returns the created object with an id", async () => {
    const data = { name: "Test Property", location: "Test Location" };
    const created = await propertiesService.createProperty(data as any);
    expect(created).toMatchObject(data);
    expect(created.propertyId).toBeDefined();
  });
});
