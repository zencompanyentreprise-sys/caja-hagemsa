import { describe, it, expect, vi } from "vitest";
import { createPropertiesRouter } from "../api.js";

describe("properties API router", () => {
  it("GET / returns list of properties", async () => {
    const mockService = {
      getAllProperties: vi.fn(async () => [{ id: 1, name: "A" }]),
      createProperty: vi.fn(async (d: any) => ({ id: 2, ...d })),
    } as any;

    const router = createPropertiesRouter(mockService);
    const res = await router.fetch(new Request("http://localhost/", { method: "GET" }));
    expect(res.status).toBe(200);
    const body = await res.json();
    expect(body).toHaveProperty("properties");
    expect(Array.isArray(body.properties)).toBe(true);
    expect(mockService.getAllProperties).toHaveBeenCalled();
  });

  it("POST / creates a property and returns 201", async () => {
    const mockService = {
      getAllProperties: vi.fn(async () => []),
      createProperty: vi.fn(async (d: any) => ({ id: 99, ...d })),
    } as any;

    const router = createPropertiesRouter(mockService);
    const payload = { name: "New", location: "Loc" };
    const res = await router.fetch(
      new Request("http://localhost/", {
        method: "POST",
        headers: { "content-type": "application/json" },
        body: JSON.stringify(payload),
      })
    );

    expect(res.status).toBe(201);
    const created = await res.json();
    expect(created).toMatchObject(payload);
    expect(created.id).toBeDefined();
    expect(mockService.createProperty).toHaveBeenCalledWith(payload);
  });
});
