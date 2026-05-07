import { Hono } from "hono";
import { propertiesService, type PropertiesService } from "./service.js";

export function createPropertiesRouter(propertiesService: PropertiesService) {
  return new Hono()
    .get("/", async (c) => {
      const properties = await propertiesService.getAllProperties();
      return c.json({
        message: "List of properties",
        properties,
      });
    })
    .post("/", async (c) => {
      const body = await c.req.json();
      const newProperty = await propertiesService.createProperty(body);

      return c.json(newProperty, 201);
    })
    .put('/:id', async (c) => {
      const id = Number(c.req.param('id'));
      const body = await c.req.json();
      await propertiesService.updateProperty(id, body);
      return c.body(null, 204);
    })
}

export const properties = createPropertiesRouter(propertiesService);
